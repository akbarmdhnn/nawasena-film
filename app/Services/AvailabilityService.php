<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Exceptions\SlotUnavailableException;
use App\Models\Booking;
use App\Models\ScheduleBlock;
use Carbon\CarbonImmutable;
use Closure;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    /* ---------- konfigurasi & util ---------- */

    public function capacityHours(): int
    {
        return (int) config('booking.daily_capacity_hours', 12);
    }

    public function openMinutes(): int
    {
        return $this->toMinutes(config('booking.open_time', '08:00'));
    }

    public function closeMinutes(): int
    {
        return $this->toMinutes(config('booking.close_time', '20:00'));
    }

    public function parseDate(string|DateTimeInterface $date): CarbonImmutable
    {
        $str = $date instanceof DateTimeInterface ? $date->format('Y-m-d') : $date;

        return CarbonImmutable::parse($str, config('booking.timezone'))->startOfDay();
    }

    public function toMinutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $h * 60 + $m;
    }

    public function fmt(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }

    public function endTime(string $start, int $durationHours): string
    {
        return $this->fmt($this->toMinutes($start) + $durationHours * 60);
    }

    /** Status booking yang mengunci jam. */
    protected function blockingStatuses(): array
    {
        $statuses = [BookingStatus::Approved->value];

        if (config('booking.hold_pending', true)) {
            $statuses[] = BookingStatus::PendingReview->value;
        }

        return $statuses;
    }

    /* ---------- aturan tanggal ---------- */

    public function isDateOpen(CarbonImmutable $date): bool
    {
        $today = CarbonImmutable::now(config('booking.timezone'))->startOfDay();
        $min   = $today->addDays((int) config('booking.min_lead_days', 0));
        $max   = $today->addDays((int) config('booking.max_advance_days', 365));

        return $date->gte($min) && $date->lte($max);
    }

    /* ---------- interval terpakai ---------- */

    /**
     * Ambil interval sibuk (menit) per tanggal dari booking + schedule_blocks.
     *
     * @return array<string, array<int, array{0:int,1:int}>>
     */
    protected function loadIntervals(
        CarbonImmutable $from,
        CarbonImmutable $to,
        ?int $ignoreBookingId = null,
        bool $lock = false
    ): array {
        $map = [];

        $bookings = Booking::query()
            ->whereBetween('event_date', [$from->toDateString(), $to->toDateString()])
            ->whereIn('status', $this->blockingStatuses())
            ->when($ignoreBookingId, fn ($q) => $q->whereKeyNot($ignoreBookingId))
            ->when($lock, fn ($q) => $q->lockForUpdate())
            ->get(['id', 'event_date', 'start_time', 'end_time']);

        foreach ($bookings as $b) {
            $map[$b->event_date->toDateString()][] = [
                $this->toMinutes($b->start_time),
                $this->toMinutes($b->end_time),
            ];
        }

        $blocks = ScheduleBlock::query()
            ->whereBetween('block_date', [$from->toDateString(), $to->toDateString()])
            ->when($lock, fn ($q) => $q->lockForUpdate())
            ->get();

        foreach ($blocks as $blk) {
            $map[$blk->block_date->toDateString()][] = $blk->is_full_day
                ? [$this->openMinutes(), $this->closeMinutes()]
                : [$this->toMinutes($blk->start_time), $this->toMinutes($blk->end_time)];
        }

        return array_map(fn ($iv) => $this->merge($iv), $map);
    }

    protected function merge(array $intervals): array
    {
        usort($intervals, fn ($a, $b) => $a[0] <=> $b[0]);
        $merged = [];

        foreach ($intervals as [$s, $e]) {
            if ($merged && $s <= $merged[array_key_last($merged)][1]) {
                $merged[array_key_last($merged)][1] = max($merged[array_key_last($merged)][1], $e);
            } else {
                $merged[] = [$s, $e];
            }
        }

        return $merged;
    }

    protected function usedMinutes(array $intervals): int
    {
        $open = $this->openMinutes();
        $close = $this->closeMinutes();
        $sum = 0;

        foreach ($intervals as [$s, $e]) {
            $sum += max(0, min($e, $close) - max($s, $open));
        }

        return $sum;
    }

    protected function overlaps(int $s, int $e, array $intervals): bool
    {
        foreach ($intervals as [$is, $ie]) {
            if ($s < $ie && $e > $is) {
                return true;
            }
        }

        return false;
    }

    /* ---------- API publik: cek sisa jam ---------- */

    public function usedHours(string|DateTimeInterface $date, ?int $ignoreBookingId = null): float
    {
        $d = $this->parseDate($date);
        $iv = $this->loadIntervals($d, $d, $ignoreBookingId)[$d->toDateString()] ?? [];

        return round($this->usedMinutes($iv) / 60, 2);
    }

    public function remainingHours(string|DateTimeInterface $date, ?int $ignoreBookingId = null): float
    {
        return max(0, round($this->capacityHours() - $this->usedHours($date, $ignoreBookingId), 2));
    }

    /* ---------- API publik: slot & muat durasi ---------- */

    /**
     * Daftar jam mulai yang tersedia untuk durasi tertentu.
     *
     * @return array<int, array{start:string,end:string,label:string}>
     */
    public function availableSlots(string|DateTimeInterface $date, int $durationHours, ?array $intervals = null): array
    {
        $d = $this->parseDate($date);

        if (! $this->isDateOpen($d)) {
            return [];
        }

        $intervals ??= $this->loadIntervals($d, $d)[$d->toDateString()] ?? [];
        $dur   = $durationHours * 60;
        $open  = $this->openMinutes();
        $close = $this->closeMinutes();

        if ($this->capacityHours() * 60 - $this->usedMinutes($intervals) < $dur) {
            return [];
        }

        $now = CarbonImmutable::now(config('booking.timezone'));
        $earliest = $d->isSameDay($now) ? ($now->hour * 60 + $now->minute) : $open;

        $slots = [];
        for ($s = $open; $s + $dur <= $close; $s += 60) {
            if ($s <= $earliest && $d->isSameDay($now)) {
                continue;
            }
            if ($this->overlaps($s, $s + $dur, $intervals)) {
                continue;
            }
            $slots[] = [
                'start' => $this->fmt($s),
                'end'   => $this->fmt($s + $dur),
                'label' => $this->fmt($s).' – '.$this->fmt($s + $dur),
            ];
        }

        return $slots;
    }

    public function canFit(string|DateTimeInterface $date, int $durationHours): bool
    {
        return count($this->availableSlots($date, $durationHours)) > 0;
    }

    /** Ringkasan satu tanggal (dipakai API & kalender admin). */
    public function describeDay(CarbonImmutable $date, int $durationHours, ?array $intervals = null): array
    {
        $intervals ??= $this->loadIntervals($date, $date)[$date->toDateString()] ?? [];
        $used      = round($this->usedMinutes($intervals) / 60, 2);
        $remaining = max(0, round($this->capacityHours() - $used, 2));
        $slots     = $this->availableSlots($date, $durationHours, $intervals);
        $bookable  = $this->isDateOpen($date);

        $status = match (true) {
            ! $bookable                                   => 'closed',
            $remaining <= 0 || count($slots) === 0        => 'full',
            $remaining < $this->capacityHours() / 3       => 'limited',
            default                                       => 'available',
        };

        return [
            'date'            => $date->toDateString(),
            'capacity_hours'  => $this->capacityHours(),
            'used_hours'      => $used,
            'remaining_hours' => $remaining,
            'fits'            => count($slots) > 0,
            'status'          => $status, // available | limited | full | closed
            'slots'           => $slots,
        ];
    }

    /**
     * Ringkasan per tanggal untuk rentang (max 62 hari) dalam 1 query set.
     *
     * @return array<int, array>
     */
    public function overview(string|DateTimeInterface $from, string|DateTimeInterface $to, int $durationHours): array
    {
        $f = $this->parseDate($from);
        $t = $this->parseDate($to);

        if ($t->diffInDays($f, true) > 62) {
            $t = $f->addDays(62);
        }

        $map = $this->loadIntervals($f, $t);
        $out = [];

        for ($d = $f; $d->lte($t); $d = $d->addDay()) {
            $day = $this->describeDay($d, $durationHours, $map[$d->toDateString()] ?? []);
            unset($day['slots']); // ringan untuk kalender; slot diambil via ?date=
            $out[] = $day;
        }

        return $out;
    }

    /** Hanya tanggal yang masih muat untuk durasi paket. */
    public function availableDates(string|DateTimeInterface $from, string|DateTimeInterface $to, int $durationHours): array
    {
        return array_values(array_filter(
            $this->overview($from, $to, $durationHours),
            fn ($day) => $day['fits']
        ));
    }

    /* ---------- validasi bentrok & race condition ---------- */

    /**
     * @throws SlotUnavailableException
     */
    public function assertAvailable(
        string|DateTimeInterface $date,
        string $startTime,
        int $durationHours,
        ?int $ignoreBookingId = null,
        bool $lock = false
    ): void {
        $d = $this->parseDate($date);

        if (! $this->isDateOpen($d)) {
            throw new SlotUnavailableException('Tanggal yang dipilih tidak dapat dipesan.');
        }

        $s = $this->toMinutes($startTime);
        $e = $s + $durationHours * 60;

        if ($s < $this->openMinutes() || $e > $this->closeMinutes()) {
            throw new SlotUnavailableException(sprintf(
                'Sesi harus berada dalam jam operasional %s–%s WIB.',
                config('booking.open_time'), config('booking.close_time')
            ));
        }

        $now = CarbonImmutable::now(config('booking.timezone'));
        if ($d->isSameDay($now) && $s <= $now->hour * 60 + $now->minute) {
            throw new SlotUnavailableException('Jam mulai yang dipilih sudah lewat.');
        }

        $intervals = $this->loadIntervals($d, $d, $ignoreBookingId, $lock)[$d->toDateString()] ?? [];

        if ($this->overlaps($s, $e, $intervals)) {
            throw new SlotUnavailableException('Jam yang dipilih sudah terisi atau diblokir. Silakan pilih jam lain.');
        }

        if ($this->usedMinutes($intervals) + $durationHours * 60 > $this->capacityHours() * 60) {
            throw new SlotUnavailableException('Sisa kapasitas jam pada tanggal tersebut tidak mencukupi.');
        }
    }

    /**
     * Jalankan $callback di dalam transaksi setelah slot divalidasi dengan row-lock.
     * Dua request bersamaan: yang kalah deadlock di-retry (3x), lalu gagal dengan
     * SlotUnavailableException karena melihat booking pemenang.
     * Dipakai juga oleh admin approve (re-validasi) di Prompt #2.
     */
    public function runLocked(
        string|DateTimeInterface $date,
        string $startTime,
        int $durationHours,
        Closure $callback,
        ?int $ignoreBookingId = null
    ): mixed {
        return DB::transaction(function () use ($date, $startTime, $durationHours, $callback, $ignoreBookingId) {
            $this->assertAvailable($date, $startTime, $durationHours, $ignoreBookingId, lock: true);

            return $callback();
        }, 3);
    }
}