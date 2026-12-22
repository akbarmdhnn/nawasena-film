@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $pct = $capacity['cap'] > 0 ? min(100, round($capacity['used'] / $capacity['cap'] * 100)) : 0;
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <a href="{{ route('admin.bookings.index', ['from' => $today, 'to' => $today]) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
        <p class="text-sm font-medium text-slate-500">Booking hari ini</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['today_events'] }}</p>
        <p class="mt-1 text-xs text-slate-500">Acara berlangsung hari ini · {{ $stats['created_today'] }} booking baru masuk</p>
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'pending_review']) }}" class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm transition hover:shadow-md">
        <p class="text-sm font-medium text-amber-800">Menunggu konfirmasi</p>
        <p class="mt-2 text-3xl font-extrabold text-amber-900">{{ $stats['pending_bookings'] }}</p>
        <p class="mt-1 text-xs text-amber-700">Booking berstatus pending review</p>
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'pending_review']) }}" class="rounded-2xl border border-sky-200 bg-sky-50 p-5 shadow-sm transition hover:shadow-md">
        <p class="text-sm font-medium text-sky-800">DP menunggu verifikasi</p>
        <p class="mt-2 text-3xl font-extrabold text-sky-900">{{ $stats['pending_payments'] }}</p>
        <p class="mt-1 text-xs text-sky-700">Bukti pembayaran belum diperiksa</p>
    </a>
    <a href="{{ route('admin.schedule.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
        <p class="text-sm font-medium text-slate-500">Slot terblokir (mendatang)</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['blocked_slots'] }}</p>
        <p class="mt-1 text-xs text-slate-500">{{ $stats['blocked_full'] }} blokir sehari penuh</p>
    </a>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-bold text-slate-900">Kapasitas hari ini</h2>
        <p class="text-sm text-slate-600">Terpakai <b>{{ rtrim(rtrim(number_format($capacity['used'], 2, ',', ''), '0'), ',') ?: '0' }}</b> jam ·
            sisa <b class="text-emerald-700">{{ rtrim(rtrim(number_format($capacity['remaining'], 2, ',', ''), '0'), ',') ?: '0' }}</b> dari {{ $capacity['cap'] }} jam</p>
    </div>
    <div class="mt-3 h-3 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-brand-500" style="width: {{ $pct }}%"></div></div>
</div>

<div class="grid gap-6 xl:grid-cols-2">
    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold text-slate-900">Perlu dikonfirmasi</h2>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending_review']) }}" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse ($pending as $b)
                <li>
                    <a href="{{ route('admin.bookings.show', $b) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $b->customer_name }} <span class="font-mono text-xs font-normal text-slate-400">{{ $b->booking_code }}</span></p>
                            <p class="truncate text-xs text-slate-500">{{ $b->package->name }} · {{ $b->event_date->format('d M Y') }} · {{ $b->time_range }}</p>
                        </div>
                        @include('admin.partials.badge', ['color' => $b->latestPayment?->status === 'verified' ? 'green' : 'amber', 'label' => $b->latestPayment ? ($b->latestPayment->status === 'verified' ? 'DP OK' : 'DP cek') : 'Tanpa DP'])
                    </a>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada booking yang menunggu. 🎉</li>
            @endforelse
        </ul>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold text-slate-900">Jadwal 7 hari ke depan</h2>
            <a href="{{ route('admin.schedule.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">Kalender</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse ($upcoming as $b)
                <li>
                    <a href="{{ route('admin.bookings.show', $b) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $b->customer_name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $b->package->name }} · {{ $b->location ?: 'Lokasi belum diisi' }}</p>
                        </div>
                        <div class="shrink-0 text-right text-xs">
                            <p class="font-bold text-slate-800">{{ $b->event_date->translatedFormat('D, d M') }}</p>
                            <p class="text-slate-500">{{ substr($b->start_time, 0, 5) }}–{{ substr($b->end_time, 0, 5) }}</p>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-slate-500">Belum ada jadwal yang disetujui dalam 7 hari ke depan.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection