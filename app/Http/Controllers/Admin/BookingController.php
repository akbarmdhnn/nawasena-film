<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Exceptions\InvalidBookingStateException;
use App\Exceptions\SlotUnavailableException;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\AvailabilityService;
use App\Services\BookingWorkflowService;
use App\Services\WhatsAppLinkService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $dateRules = ['nullable', 'date_format:Y-m-d'];
        $toRules   = $request->filled('from') ? [...$dateRules, 'after_or_equal:from'] : $dateRules;

        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_map(fn ($c) => $c->value, BookingStatus::cases()))],
            'from'   => $dateRules,
            'to'     => $toRules,
            'q'      => ['nullable', 'string', 'max:100'],
        ]);

        $bookings = Booking::with(['package', 'latestPayment'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->whereDate('event_date', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->whereDate('event_date', '<=', $d))
            ->when($filters['q'] ?? null, function ($q, $s) {
                $like = '%'.addcslashes($s, '%_\\').'%';
                $q->where(fn ($w) => $w->where('booking_code', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('customer_phone', 'like', $like));
            })
            ->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $counts = DB::table('bookings')->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'counts'   => $counts,
            'filters'  => $filters,
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function show(Booking $booking, WhatsAppLinkService $wa): View
    {
        $booking->load(['package', 'payments']);

        $waType = match ($booking->status) {
            BookingStatus::Approved  => 'approved',
            BookingStatus::Rejected  => 'rejected',
            BookingStatus::Cancelled => 'cancelled',
            default                  => null,
        };

        $waLabel = match ($waType) {
            'approved'  => 'Kirim konfirmasi jadwal via WhatsApp',
            'rejected'  => 'Kirim pemberitahuan penolakan via WhatsApp',
            'cancelled' => 'Kirim pemberitahuan pembatalan via WhatsApp',
            default     => 'Hubungi customer via WhatsApp',
        };

        $waUrl = $waType
            ? $wa->customerLink($booking, $waType)
            : 'https://wa.me/'.preg_replace('/\D/', '', $booking->customer_phone);

        return view('admin.bookings.show', compact('booking', 'waUrl', 'waLabel'));
    }

    /** Slot untuk dropdown reschedule (booking ini diabaikan agar jamnya sendiri tidak dianggap terisi). */
    public function slots(Request $request, Booking $booking, AvailabilityService $svc): JsonResponse
    {
        $v = $request->validate(['date' => ['required', 'date_format:Y-m-d']]);

        return response()->json([
            'data' => $svc->availableSlotsIgnoring($v['date'], $booking->duration_hours, $booking->id),
        ]);
    }

    public function approve(Request $request, Booking $booking, BookingWorkflowService $flow): RedirectResponse
    {
        $note = $request->validate(['admin_note' => ['nullable', 'string', 'max:500']])['admin_note'] ?? null;

        return $this->run($booking, fn () => $flow->approve($booking, $note),
            'Booking disetujui dan slot sudah dikunci. Kirim konfirmasi ke customer lewat tombol WhatsApp.');
    }

    public function reject(Request $request, Booking $booking, BookingWorkflowService $flow): RedirectResponse
    {
        $note = $request->validate(['admin_note' => ['required', 'string', 'max:500']])['admin_note'];

        return $this->run($booking, fn () => $flow->reject($booking, $note),
            'Booking ditolak. Slot kembali tersedia.');
    }

    public function cancel(Request $request, Booking $booking, BookingWorkflowService $flow): RedirectResponse
    {
        $note = $request->validate(['admin_note' => ['nullable', 'string', 'max:500']])['admin_note'] ?? null;

        return $this->run($booking, fn () => $flow->cancel($booking, $note),
            'Booking dibatalkan. Slot kembali tersedia.');
    }

    public function complete(Booking $booking, BookingWorkflowService $flow): RedirectResponse
    {
        return $this->run($booking, fn () => $flow->complete($booking), 'Booking ditandai selesai.');
    }

    public function reschedule(Request $request, Booking $booking, BookingWorkflowService $flow): RedirectResponse
    {
        $data = $request->validate([
            'event_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->run(
            $booking,
            fn () => $flow->reschedule($booking, $data['event_date'], $data['start_time'], $data['admin_note'] ?? null),
            'Jadwal berhasil diubah. Beritahu customer lewat WhatsApp.'
        );
    }

    private function run(Booking $booking, Closure $action, string $success): RedirectResponse
    {
        try {
            $action();
        } catch (SlotUnavailableException|InvalidBookingStateException $e) {
            return redirect()->route('admin.bookings.show', $booking)->with('error', $e->getMessage());
        }

        return redirect()->route('admin.bookings.show', $booking)->with('success', $success);
    }
}