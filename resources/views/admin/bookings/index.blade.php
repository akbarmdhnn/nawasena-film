@extends('admin.layouts.app')

@section('title', 'Pesanan')
@section('heading', 'Pesanan')

@section('content')
@php
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $input = 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30';
    $current = $filters['status'] ?? null;
    $payBadge = ['pending' => ['amber', 'DP menunggu'], 'verified' => ['green', 'DP verified'], 'rejected' => ['red', 'DP ditolak']];
@endphp

{{-- Tab status --}}
<div class="flex flex-wrap gap-2">
    <a href="{{ route('admin.bookings.index') }}"
       class="rounded-full border px-4 py-1.5 text-sm font-semibold {{ ! $current ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-slate-400' }}">
        Semua <span class="ml-1 opacity-70">{{ $counts->sum() }}</span>
    </a>
    @foreach ($statuses as $s)
        <a href="{{ route('admin.bookings.index', ['status' => $s->value]) }}"
           class="rounded-full border px-4 py-1.5 text-sm font-semibold {{ $current === $s->value ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-slate-400' }}">
            {{ $s->label() }} <span class="ml-1 opacity-70">{{ $counts[$s->value] ?? 0 }}</span>
        </a>
    @endforeach
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.bookings.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
    <div class="lg:col-span-2">
        <label class="mb-1 block text-xs font-semibold text-slate-500">Cari (kode / nama / WhatsApp)</label>
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="{{ $input }}" placeholder="BK-… / nama / 0812…">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">Status</label>
        <select name="status" class="{{ $input }}">
            <option value="">Semua</option>
            @foreach ($statuses as $s)
                <option value="{{ $s->value }}" @selected($current === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">Tanggal acara dari</label>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="{{ $input }}">
    </div>
    <div>
        <label class="mb-1 block text-xs font-semibold text-slate-500">Sampai</label>
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="{{ $input }}">
    </div>
    <div class="flex gap-2 sm:col-span-2 lg:col-span-5">
        <button class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-600">Terapkan</button>
        <a href="{{ route('admin.bookings.index') }}" class="rounded-lg border border-slate-300 px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
    </div>
</form>

{{-- Tabel --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Paket</th>
                    <th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Pembayaran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    @php $pay = $b->latestPayment; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $b->booking_code }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $b->customer_name }}</p>
                            <p class="text-xs text-slate-500">+{{ $b->customer_phone }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $b->package->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <p class="font-medium text-slate-900">{{ $b->event_date->translatedFormat('D, d M Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $b->time_range }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-900">{{ $rp($b->total_price) }}</td>
                        <td class="px-4 py-3">
                            @if ($pay)
                                @include('admin.partials.badge', ['color' => $payBadge[$pay->status][0], 'label' => $payBadge[$pay->status][1]])
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">@include('admin.partials.badge', ['color' => $b->status->color(), 'label' => $b->status->label()])</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-12 text-center text-slate-500">Tidak ada booking yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $bookings->links() }}</div>
@endsection