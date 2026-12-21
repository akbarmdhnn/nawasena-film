<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    /**
     * GET /api/availability?package_id=1&date=2026-12-25   -> detail slot 1 tanggal
     * GET /api/availability?package_id=1&month=2026-12     -> ringkasan per tanggal 1 bulan
     * (tanpa date/month = bulan berjalan; tanpa package_id bisa pakai &duration=3)
     */
    public function __invoke(Request $request, AvailabilityService $svc): JsonResponse
    {
        $v = $request->validate([
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'duration'   => ['nullable', 'integer', 'min:1', 'max:12'],
            'date'       => ['nullable', 'date_format:Y-m-d'],
            'month'      => ['nullable', 'date_format:Y-m'],
        ]);

        $package  = isset($v['package_id']) ? Package::find($v['package_id']) : null;
        $duration = $package?->duration_hours ?? (int) ($v['duration'] ?? 1);

        if (! empty($v['date'])) {
            $day = $svc->describeDay($svc->parseDate($v['date']), $duration);

            return response()->json(['data' => $day + [
                'package_id'     => $package?->id,
                'duration_hours' => $duration,
            ]]);
        }

        $first = $svc->parseDate(($v['month'] ?? CarbonImmutable::now(config('booking.timezone'))->format('Y-m')).'-01');

        return response()->json([
            'package_id'     => $package?->id,
            'duration_hours' => $duration,
            'month'          => $first->format('Y-m'),
            'data'           => $svc->overview($first, $first->endOfMonth(), $duration),
        ]);
    }
}