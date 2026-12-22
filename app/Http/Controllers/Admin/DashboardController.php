<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\ScheduleBlock;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AvailabilityService $availability): View
    {
        $now   = CarbonImmutable::now(config('booking.timezone'));
        $today = $now->toDateString();

        $stats = [
            'today_events'     => Booking::whereDate('event_date', $today)
                ->status(BookingStatus::PendingReview, BookingStatus::Approved, BookingStatus::Completed)->count(),
            'created_today'    => Booking::whereDate('created_at', $today)->count(),
            'pending_bookings' => Booking::status(BookingStatus::PendingReview)->count(),
            'pending_payments' => Payment::where('status', 'pending')
                ->whereHas('booking', fn ($q) => $q->status(BookingStatus::PendingReview, BookingStatus::Approved))
                ->count(),
            'blocked_slots'    => ScheduleBlock::whereDate('block_date', '>=', $today)->count(),
            'blocked_full'     => ScheduleBlock::whereDate('block_date', '>=', $today)->whereNull('start_time')->count(),
        ];

        $capacity = [
            'cap'       => $availability->capacityHours(),
            'used'      => $availability->usedHours($today),
            'remaining' => $availability->remainingHours($today),
        ];

        $pending = Booking::with(['package', 'latestPayment'])
            ->status(BookingStatus::PendingReview)
            ->orderBy('event_date')->orderBy('start_time')
            ->limit(8)->get();

        $upcoming = Booking::with('package')
            ->status(BookingStatus::Approved)
            ->whereBetween('event_date', [$today, $now->addDays(7)->toDateString()])
            ->orderBy('event_date')->orderBy('start_time')
            ->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'capacity', 'pending', 'upcoming', 'today'));
    }
}