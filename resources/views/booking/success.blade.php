@extends('layouts.app')

@section('title', 'Booking Berhasil — '.$booking->booking_code)

@section('content')
@php
    $badge = [
        'amber' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'green' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'red'   => 'bg-red-100 text-red-800 ring-red-200',
        'gray'  => 'bg-slate-100 text-slate-700 ring-slate-200',
        'blue'  => 'bg-sky-100 text-sky-800 ring-sky-200',
    ][$booking->status->color()];

    $payment = $booking->latestPayment;
    $payLabel = ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];

    $statusNote = match ($booking->status->value) {
        'pending_review' => ['Booking Anda sedang diperiksa admin. Jam yang dipilih ditahan untuk Anda. Konfirmasi akan dikirim via WhatsApp.', 'border-amber-200 bg-amber-50 text-amber-900'],
        'approved'       => ['Booking Anda sudah dikonfirmasi. Sampai jumpa di hari H!', 'border-emerald-200 bg-emerald-50 text-emerald-900'],
        'rejected'       => ['Mohon maaf, booking ini tidak dapat disetujui. Silakan hubungi admin untuk jadwal lain.'.($booking->admin_note ? ' Alasan: '.$booking->admin_note : ''), 'border-red-200 bg-red-50 text-red-900'],
        'cancelled'      => ['Booking ini telah dibatalkan.'.($booking->admin_note ? ' Catatan: '.$booking->admin_note : ''), 'border-slate-200 bg-slate-50 text-slate-800'],
        default          => ['Terima kasih telah menggunakan jasa kami.', 'border-sky-200 bg-sky-50 text-sky-900'],
    };
@endphp

<section class="bg-slate-50 py-14 sm:py-20">
    <div class="mx-auto max-w-2xl px-4">
        <div class="text-center">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-emerald-600">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <h1 class="mt-5 text-3xl font-extrabold text-slate-900">Booking berhasil dikirim!</h1>
            <p class="mt-2 text-slate-600">Terima kasih, <span class="font-semibold">{{ $booking->customer_name }}</span>. Simpan kode booking dan halaman ini untuk memantau status pesanan.</p>
        </div>

        {{-- Kode booking --}}
        <div class="mt-8 rounded-2xl border-2 border-dashed border-brand-300 bg-white p-6 text-center shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Kode Booking</p>
            <p id="bookingCode" class="mt-2 font-mono text-3xl font-extrabold tracking-wider text-slate-900 sm:text-4xl">{{ $booking->booking_code }}</p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $badge }}">{{ $booking->status->label() }}</span>
                <button type="button" data-copy="{{ $booking->booking_code }}" class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">Salin kode</button>
            </div>
        </div>

        <div class="mt-4 rounded-xl border p-4 text-sm {{ $statusNote[1] }}">{{ $statusNote[0] }}</div>

        {{-- Ringkasan --}}
        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-100 px-6 py-4 text-base font-bold text-slate-900">Ringkasan pesanan</h2>
            <dl class="divide-y divide-slate-100 text-sm">
                @foreach ([
                    'Paket'    => $booking->package->name,
                    'Tanggal'  => $booking->event_date_long,
                    'Jam'      => $booking->time_range.' ('.$booking->duration_hours.' jam)',
                    'Lokasi'   => $booking->location ?: '-',
                    'Nama'     => $booking->customer_name,
                    'WhatsApp' => '+'.$booking->customer_phone,
                ] as $label => $value)
                    <div class="flex justify-between gap-6 px-6 py-3">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="text-right font-semibold text-slate-900">{{ $value }}</dd>
                    </div>
                @endforeach
                <div class="flex justify-between gap-6 px-6 py-3">
                    <dt class="text-slate-500">Total harga</dt>
                    <dd class="text-right font-extrabold text-brand-700">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</dd>
                </div>
                @if ($payment)
                    <div class="flex justify-between gap-6 px-6 py-3">
                        <dt class="text-slate-500">Pembayaran diunggah</dt>
                        <dd class="text-right font-semibold text-slate-900">
                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            <span class="ml-1 text-xs font-medium text-slate-500">({{ $payLabel[$payment->status] ?? $payment->status }})</span>
                        </dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Langkah berikutnya --}}
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-900">Langkah selanjutnya</h2>
            <ol class="mt-3 list-inside list-decimal space-y-2 text-sm text-slate-700">
                <li>Klik tombol WhatsApp di bawah untuk mengirim kode booking ke admin.</li>
                <li>Admin memeriksa bukti pembayaran Anda.</li>
                <li>Anda menerima konfirmasi jadwal (atau info perubahan) via WhatsApp.</li>
            </ol>
        </div>

        {{-- CTA --}}
        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener"
               class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-emerald-500 px-6 py-4 text-base font-bold text-white shadow transition hover:bg-emerald-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                Konfirmasi via WhatsApp ke Admin
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-4 text-base font-semibold text-slate-700 hover:bg-slate-50">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            var text = btn.dataset.copy;
            try { await navigator.clipboard.writeText(text); }
            catch (e) { var t = document.createElement('textarea'); t.value = text; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); }
            var old = btn.textContent; btn.textContent = 'Tersalin ✓';
            setTimeout(function () { btn.textContent = old; }, 1500);
        });
    });
</script>
@endpush