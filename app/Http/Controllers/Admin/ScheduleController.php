<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreScheduleBlockRequest;
use App\Models\Booking;
use App\Models\ScheduleBlock;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request, AvailabilityService $svc): View
    {
        $request->validate([
            'bulan'   => ['nullable', 'date_format:Y-m'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $tz    = config('booking.timezone');
        $today = CarbonImmutable::now($tz)->toDateString();
        $month = $svc->parseDate(($request->query('bulan') ?: CarbonImmutable::now($tz)->format('Y-m')).'-01');
        $end   = $month->endOfMonth();
        $cap   = $svc->capacityHours();

        $bookingsByDate = Booking::query()
            ->whereBetween('event_date', [$month->toDateString(), $end->toDateString()])
            ->status(BookingStatus::PendingReview, BookingStatus::Approved)
            ->get(['id', 'event_date', 'status'])
            ->groupBy(fn ($b) => $b->event_date->toDateString());

        $blocksByDate = ScheduleBlock::query()
            ->whereBetween('block_date', [$month->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy(fn ($b) => $b->block_date->toDateString());

        $cells = array_fill(0, $month->dayOfWeekIso - 1, null);

        foreach ($svc->overview($month, $end, 1) as $day) {
            $list = $bookingsByDate->get($day['date'], collect());

            $cells[] = [
                'date'      => $day['date'],
                'day'       => (int) substr($day['date'], 8, 2),
                'used'      => $day['used_hours'],
                'remaining' => $day['remaining_hours'],
                'pending'   => $list->filter(fn ($b) => $b->status === BookingStatus::PendingReview)->count(),
                'approved'  => $list->filter(fn ($b) => $b->status === BookingStatus::Approved)->count(),
                'blocked'   => $blocksByDate->has($day['date']),
                'level'     => $day['used_hours'] >= $cap ? 'full' : ($day['used_hours'] > 0 ? 'partial' : 'free'),
                'is_today'  => $day['date'] === $today,
                'is_past'   => $day['date'] < $today,
            ];
        }

        $selected = $request->query('tanggal');
        if ($selected && ! str_starts_with($selected, $month->format('Y-m'))) {
            $selected = null;
        }

        $selectedBookings = $selected
            ? Booking::with('package')->where('event_date', $selected)
                ->status(BookingStatus::PendingReview, BookingStatus::Approved)
                ->orderBy('start_time')->get()
            : collect();

        $selectedBlocks = $selected ? $blocksByDate->get($selected, collect()) : collect();

        $upcomingBlocks = ScheduleBlock::with('creator')
            ->whereDate('block_date', '>=', $today)
            ->orderBy('block_date')->orderBy('start_time')
            ->limit(50)->get();

        $hours = [];
        for ($m = $svc->openMinutes(); $m <= $svc->closeMinutes(); $m += 60) {
            $hours[] = $svc->fmt($m);
        }

        return view('admin.schedule.index', [
            'month'            => $month,
            'cells'            => $cells,
            'cap'              => $cap,
            'selected'         => $selected,
            'selectedBookings' => $selectedBookings,
            'selectedBlocks'   => $selectedBlocks,
            'upcomingBlocks'   => $upcomingBlocks,
            'hours'            => $hours,
            'today'            => $today,
        ]);
    }

    public function store(StoreScheduleBlockRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $block = ScheduleBlock::create([
            'block_date' => $data['block_date'],
            'start_time' => $data['start_time'] ?? null,
            'end_time'   => $data['end_time'] ?? null,
            'reason'     => $data['reason'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        // Peringatan jika blokir menimpa booking aktif (booking TIDAK dibatalkan otomatis).
        $conflicts = Booking::query()
            ->where('event_date', $data['block_date'])
            ->status(BookingStatus::PendingReview, BookingStatus::Approved)
            ->when(! $block->is_full_day, fn ($q) => $q
                ->where('start_time', '<', $data['end_time'].':00')
                ->where('end_time', '>', $data['start_time'].':00'))
            ->pluck('booking_code');

        $redirect = redirect()
            ->route('admin.schedule.index', ['bulan' => substr($data['block_date'], 0, 7), 'tanggal' => $data['block_date']])
            ->with('success', 'Blokir jadwal ditambahkan. Ketersediaan slot langsung diperbarui.');

        if ($conflicts->isNotEmpty()) {
            $redirect->with('warning', 'Perhatian: blokir ini menimpa booking aktif ('.$conflicts->implode(', ').
                '). Booking tidak dibatalkan otomatis; ubah jadwal atau batalkan secara manual.');
        }

        return $redirect;
    }

    public function destroy(ScheduleBlock $block): RedirectResponse
    {
        $date = $block->block_date;
        $block->delete();

        return redirect()
            ->route('admin.schedule.index', ['bulan' => $date->format('Y-m'), 'tanggal' => $date->toDateString()])
            ->with('success', 'Blokir dihapus. Slot kembali tersedia.');
    }
}