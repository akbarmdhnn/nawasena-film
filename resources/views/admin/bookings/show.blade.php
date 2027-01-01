@extends('admin.layouts.app')

@section('title', 'Booking '.$booking->booking_code)
@section('heading', 'Detail Pesanan')

@section('content')
@php
    use App\Enums\BookingStatus;

    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    $input = 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30';
    $isPending  = $booking->status === BookingStatus::PendingReview;
    $isApproved = $booking->status === BookingStatus::Approved;
    $payBadge = ['pending' => ['amber', 'Menunggu verifikasi'], 'verified' => ['green', 'Terverifikasi'], 'rejected' => ['red', 'Ditolak']];
@endphp

<a href="{{ route('admin.bookings.index') }}" class="inline-block text-sm font-semibold text-slate-500 hover:text-slate-800">← Kembali ke daftar</a>

<div class="flex flex-wrap items-center gap-3">
    <h2 class="font-mono text-2xl font-extrabold text-slate-900">{{ $booking->booking_code }}</h2>
    @include('admin.partials.badge', ['color' => $booking->status->color(), 'label' => $booking->status->label()])
    <span class="text-xs text-slate-500">Dibuat {{ $booking->created_at->translatedFormat('d M Y H:i') }} WIB</span>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    {{-- ===== KIRI ===== --}}
    <div class="space-y-6 lg:col-span-2">
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-900">Informasi booking</h3>
            <dl class="grid gap-x-6 gap-y-4 p-5 text-sm sm:grid-cols-2">
                @foreach ([
                    'Customer'   => $booking->customer_name,
                    'WhatsApp'   => '+'.$booking->customer_phone,
                    'Email'      => $booking->customer_email ?: '-',
                    'Paket'      => $booking->package->name.' ('.$booking->duration_hours.' jam)',
                    'Tanggal'    => $booking->event_date_long,
                    'Jam'        => $booking->time_range,
                    'Lokasi'     => $booking->location ?: '-',
                    'Total harga'=> $rp($booking->total_price),
                ] as $label => $value)
                    <div><dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</dt><dd class="mt-0.5 font-semibold text-slate-900">{{ $value }}</dd></div>
                @endforeach
                <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Catatan customer</dt><dd class="mt-0.5 whitespace-pre-line text-slate-700">{{ $booking->notes ?: '-' }}</dd></div>
                @if ($booking->admin_note)
                    <div class="sm:col-span-2 rounded-lg bg-slate-50 p-3"><dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Catatan admin</dt><dd class="mt-0.5 whitespace-pre-line text-slate-800">{{ $booking->admin_note }}</dd></div>
                @endif
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h3 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-900">Pembayaran & bukti transfer</h3>
            <div class="divide-y divide-slate-100">
                @forelse ($booking->payments as $pay)
                    <div class="grid gap-4 p-5 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            @if ($pay->proof_is_pdf)
                                <a href="{{ $pay->proof_url }}" target="_blank" rel="noopener" class="grid h-40 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700 hover:bg-slate-100">📄 Buka PDF</a>
                            @else
                                <a href="{{ $pay->proof_url }}" target="_blank" rel="noopener">
                                    <img src="{{ $pay->proof_url }}" alt="Bukti pembayaran" class="h-40 w-full rounded-lg border border-slate-200 bg-slate-50 object-cover">
                                </a>
                            @endif
                        </div>
                        <div class="space-y-3 sm:col-span-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-lg font-extrabold text-slate-900">{{ $rp($pay->amount) }}</p>
                                @include('admin.partials.badge', ['color' => $payBadge[$pay->status][0], 'label' => $payBadge[$pay->status][1]])
                            </div>
                            <p class="text-xs text-slate-500">
                                {{ $pay->bank_name ? 'Bank: '.$pay->bank_name.' · ' : '' }}{{ $pay->account_name ? 'a.n. '.$pay->account_name.' · ' : '' }}
                                Diunggah {{ ($pay->paid_at ?? $pay->created_at)->translatedFormat('d M Y H:i') }}
                                @if ($pay->verified_at) · Diverifikasi {{ $pay->verified_at->translatedFormat('d M Y H:i') }} @endif
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ([
                                    'verified' => ['Verifikasi', 'bg-emerald-600 hover:bg-emerald-700 text-white', 'Verifikasi bukti bayar?', 'Bukti transfer ini akan ditandai terverifikasi.', 'Ya, verifikasi', 'success'],
                                    'rejected' => ['Tolak bukti', 'bg-red-600 hover:bg-red-700 text-white', 'Tolak bukti bayar?', 'Bukti transfer ini akan ditandai ditolak.', 'Ya, tolak bukti', 'danger'],
                                    'pending'  => ['Set menunggu', 'bg-slate-200 hover:bg-slate-300 text-slate-800', 'Kembalikan ke menunggu?', 'Status bukti bayar akan diubah menjadi menunggu verifikasi.', 'Ya, ubah status', 'primary'],
                                ] as $st => [$lbl, $cls, $cTitle, $cMsg, $cLbl, $cVar])
                                    @if ($pay->status !== $st)
                                        <form method="POST" action="{{ route('admin.payments.update', $pay) }}"
                                              data-confirm
                                              data-confirm-title="{{ $cTitle }}"
                                              data-confirm-message="{{ $cMsg }}"
                                              data-confirm-label="{{ $cLbl }}"
                                              data-confirm-variant="{{ $cVar }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $st }}">
                                            <button class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $cls }}">{{ $lbl }}</button>
                                        </form>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada pembayaran tercatat.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- ===== KANAN: AKSI ===== --}}
    <div class="space-y-6">
        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
           class="flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3.5 text-center text-sm font-bold text-white shadow transition hover:bg-emerald-600">
            💬 {{ $waLabel }}
        </a>

        @if ($isPending)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Konfirmasi booking</h3>
                <p class="mt-1 text-xs text-slate-500">Slot divalidasi ulang saat menyetujui. Bukti bayar berstatus menunggu otomatis ditandai terverifikasi.</p>
                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="mt-3 space-y-2"
                      data-confirm
                      data-confirm-title="Setujui booking ini?"
                      data-confirm-message="Slot akan dikunci dan bukti bayar berstatus menunggu otomatis ditandai terverifikasi."
                      data-confirm-label="Ya, setujui"
                      data-confirm-variant="success">
                    @csrf
                    <textarea name="admin_note" rows="2" maxlength="500" class="{{ $input }}" placeholder="Catatan untuk customer (opsional)"></textarea>
                    <button class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">✓ Setujui & kunci slot</button>
                </form>

                <details class="mt-4 rounded-lg border border-red-200 bg-red-50/50 p-3">
                    <summary class="cursor-pointer text-sm font-semibold text-red-700">Tolak booking</summary>
                    <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="mt-3 space-y-2"
                          data-confirm
                          data-confirm-title="Tolak booking ini?"
                          data-confirm-message="Booking akan ditolak dan slot jadwalnya akan dibebaskan."
                          data-confirm-label="Ya, tolak booking"
                          data-confirm-variant="danger">
                        @csrf
                        <textarea name="admin_note" rows="2" required maxlength="500" class="{{ $input }}" placeholder="Alasan penolakan (wajib, dikirim ke customer)"></textarea>
                        <button class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-700">Tolak & bebaskan slot</button>
                    </form>
                </details>
            </section>
        @endif

        @if ($isApproved)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Setelah acara</h3>
                <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}" class="mt-3"
                      data-confirm
                      data-confirm-title="Tandai booking selesai?"
                      data-confirm-message="Status booking akan diubah menjadi selesai."
                      data-confirm-label="Ya, tandai selesai"
                      data-confirm-variant="primary">
                    @csrf
                    <button class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-700">Tandai selesai</button>
                </form>
            </section>
        @endif

        @if ($isPending || $isApproved)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Ubah jadwal</h3>
                <p class="mt-1 text-xs text-slate-500">Durasi tetap {{ $booking->duration_hours }} jam. Hanya slot kosong yang muncul.</p>
                <form method="POST" action="{{ route('admin.bookings.reschedule', $booking) }}" class="mt-3 space-y-3"
                      data-confirm
                      data-confirm-title="Ubah jadwal booking?"
                      data-confirm-message="Tanggal dan jam mulai booking ini akan diperbarui ke slot baru."
                      data-confirm-label="Ya, simpan jadwal"
                      data-confirm-variant="primary">
                    @csrf
                    <div>
                        <label for="rs_date" class="mb-1 block text-xs font-semibold text-slate-500">Tanggal baru</label>
                        <input type="date" id="rs_date" name="event_date" required value="{{ old('event_date', $booking->event_date->toDateString()) }}" min="{{ now(config('booking.timezone', config('app.timezone', 'Asia/Jakarta')))->toDateString() }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="rs_time" class="mb-1 block text-xs font-semibold text-slate-500">Jam mulai</label>
                        <select id="rs_time" name="start_time" required class="{{ $input }}"><option value="">Memuat…</option></select>
                    </div>
                    <textarea name="admin_note" rows="2" maxlength="500" class="{{ $input }}" placeholder="Catatan perubahan (opsional)"></textarea>
                    <button class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-brand-600">Simpan jadwal baru</button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <details>
                    <summary class="cursor-pointer text-sm font-semibold text-red-700">Batalkan booking</summary>
                    <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" class="mt-3 space-y-2"
                          data-confirm
                          data-confirm-title="Batalkan booking ini?"
                          data-confirm-message="Booking akan dibatalkan dan slot jadwalnya akan dibebaskan."
                          data-confirm-label="Ya, batalkan"
                          data-confirm-variant="danger">
                        @csrf
                        <textarea name="admin_note" rows="2" maxlength="500" class="{{ $input }}" placeholder="Alasan pembatalan (opsional, ikut dikirim di WhatsApp)"></textarea>
                        <button class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-700">Batalkan & bebaskan slot</button>
                    </form>
                </details>
            </section>
        @endif
    </div>
</div>
@endsection

@if ($isPending || $isApproved)
@push('scripts')
<script>
(function () {
    var slotsUrl = {{ \Illuminate\Support\Js::from(route('admin.bookings.slots', $booking)) }};
    var currentDate = {{ \Illuminate\Support\Js::from($booking->event_date->toDateString()) }};
    var currentStart = {{ \Illuminate\Support\Js::from(old('start_time', substr($booking->start_time, 0, 5))) }};
    var dateEl = document.getElementById('rs_date');
    var timeEl = document.getElementById('rs_time');
    var token = 0;

    function setOptions(items, preselect, placeholder) {
        timeEl.innerHTML = '';
        var ph = document.createElement('option');
        ph.value = ''; ph.textContent = placeholder; timeEl.appendChild(ph);
        items.forEach(function (s) {
            var o = document.createElement('option');
            o.value = s.start; o.textContent = s.label;
            if (preselect && s.start === preselect) o.selected = true;
            timeEl.appendChild(o);
        });
    }

    function load(preselect) {
        if (!dateEl.value) { setOptions([], null, 'Pilih tanggal dulu'); return; }
        var my = ++token;
        setOptions([], null, 'Memuat…');
        fetch(slotsUrl + '?date=' + encodeURIComponent(dateEl.value), { headers: { Accept: 'application/json' } })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
            .then(function (json) {
                if (my !== token) return;
                var slots = json.data || [];
                setOptions(slots, preselect, slots.length ? 'Pilih jam mulai' : 'Tidak ada slot kosong');
            })
            .catch(function () { if (my === token) setOptions([], null, 'Gagal memuat slot'); });
    }

    dateEl.addEventListener('change', function () { load(dateEl.value === currentDate ? currentStart : null); });
    load(currentStart);
})();
</script>
@endpush
@endif