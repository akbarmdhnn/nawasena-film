@extends('layouts.app')

@section('title', config('booking.studio.name').' — Fotografer & Videografer Profesional')

@section('content')
@php
    $studio   = config('booking.studio');
    $bank     = config('booking.bank');
    $dp       = (int) config('booking.dp_percent', 50);
    $catLabel = ['photo' => 'Foto', 'video' => 'Video', 'combo' => 'Foto + Video'];
    $catColor = ['photo' => 'bg-sky-100 text-sky-800', 'video' => 'bg-violet-100 text-violet-800', 'combo' => 'bg-brand-100 text-brand-800'];
    $input    = 'block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30';
@endphp

{{-- ============ HERO ============ --}}
<section id="top" class="relative isolate overflow-hidden bg-slate-900">
    <img src="https://picsum.photos/seed/hero-studio/1800/1000" alt=""
         class="absolute inset-0 -z-10 h-full w-full object-cover opacity-40">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-slate-900 via-slate-900/70 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-24 sm:py-32 lg:py-40">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-300">Fotografer & Videografer Profesional</p>
        <h1 class="mt-4 max-w-2xl text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl">
            Abadikan momen berharga Anda dengan sentuhan sinematik.
        </h1>
        <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-300">
            Pilih paket, cek jadwal kosong secara langsung, lalu booking online dalam hitungan menit. Tanpa perlu membuat akun.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="#booking" class="rounded-lg bg-brand-500 px-6 py-3 text-sm font-bold text-slate-900 shadow transition hover:bg-brand-400">
                Cek Jadwal & Booking
            </a>
            <a href="#paket" class="rounded-lg border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                Lihat Paket
            </a>
        </div>
        <dl class="mt-12 grid max-w-xl grid-cols-3 gap-6 border-t border-white/15 pt-6 text-white">
            <div><dt class="text-xs text-slate-400">Paket tersedia</dt><dd class="mt-1 text-2xl font-extrabold">{{ $packages->count() }}</dd></div>
            <div><dt class="text-xs text-slate-400">Jam operasional</dt><dd class="mt-1 text-2xl font-extrabold">08–20</dd></div>
            <div><dt class="text-xs text-slate-400">Konfirmasi</dt><dd class="mt-1 text-2xl font-extrabold">WhatsApp</dd></div>
        </dl>
    </div>
</section>

{{-- ============ KATALOG & PAKET ============ --}}
<section id="paket" class="py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Katalog & Paket</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Pilih paket sesuai kebutuhan Anda</h2>
            <p class="mt-3 text-slate-600">Harga transparan, durasi jelas. Semua paket dapat dipesan langsung secara online.</p>
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-2" id="catalogFilter">
            @foreach (['all' => 'Semua', 'photo' => 'Foto', 'video' => 'Video', 'combo' => 'Foto + Video'] as $key => $label)
                <button type="button" data-filter="{{ $key }}"
                        class="filter-btn rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ $key === 'all' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-slate-400' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @if ($packages->isEmpty())
            <p class="mt-12 text-center text-slate-500">Paket belum tersedia. Silakan hubungi admin.</p>
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $p)
                    <article data-cat="{{ $p->category }}"
                             class="package-card flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-lg">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ $p->cover_url }}" alt="{{ $p->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                            <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-bold {{ $catColor[$p->category] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $catLabel[$p->category] ?? ucfirst($p->category) }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-bold text-slate-900">{{ $p->name }}</h3>
                            @if ($p->description)
                                <p class="mt-1 text-sm text-slate-600">{{ $p->description }}</p>
                            @endif

                            <div class="mt-4 flex items-end justify-between">
                                <p class="text-2xl font-extrabold text-brand-700">{{ $p->price_formatted }}</p>
                                <p class="flex items-center gap-1 text-sm font-medium text-slate-500">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
                                    {{ $p->duration_hours }} jam
                                </p>
                            </div>

                            @if (! empty($p->features))
                                <ul class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm text-slate-700">
                                    @foreach ($p->features as $f)
                                        <li class="flex gap-2">
                                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $f }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <button type="button" data-choose-package="{{ $p->id }}"
                                    class="mt-6 w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-600">
                                Pilih Paket Ini
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ============ PORTOFOLIO ============ --}}
<section id="portofolio" class="bg-slate-50 py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Portofolio</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Hasil karya terbaru kami</h2>
            <p class="mt-3 text-slate-600">Sebagian momen yang pernah kami abadikan bersama klien.</p>
        </div>

        @if ($portfolios->isEmpty())
            <p class="mt-12 text-center text-slate-500">Portofolio akan segera hadir.</p>
        @else
            <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-3">
                @foreach ($portfolios as $item)
                    @php $href = $item->video_url ?: $item->image_url; @endphp
                    <a href="{{ $href }}" target="_blank" rel="noopener"
                       class="group relative block aspect-[4/3] overflow-hidden rounded-xl bg-slate-200">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/10 to-transparent opacity-90"></div>
                        <span class="absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $catColor[$item->category] ?? 'bg-white text-slate-700' }}">
                            {{ $catLabel[$item->category] ?? $item->category }}
                        </span>
                        @if ($item->video_url)
                            <span class="absolute right-3 top-3 grid h-8 w-8 place-items-center rounded-full bg-white/90 text-slate-900">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        @endif
                        <p class="absolute inset-x-3 bottom-3 text-sm font-semibold leading-snug text-white sm:text-base">{{ $item->title }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ============ ALUR PEMESANAN ============ --}}
<section id="alur" class="py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Alur Pemesanan</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Booking mudah dalam 4 langkah</h2>
        </div>

        <ol class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Pilih Paket & Tanggal', 'Pilih paket, lalu klik tanggal di kalender untuk melihat sisa jam dan slot yang tersedia.'],
                ['Isi Data & Transfer DP', "Lengkapi data diri, lalu transfer DP {$dp}% ke rekening studio."],
                ['Upload Bukti Bayar', 'Unggah bukti transfer. Anda langsung mendapat kode booking unik.'],
                ['Konfirmasi via WhatsApp', 'Admin memverifikasi pembayaran dan mengonfirmasi jadwal Anda lewat WhatsApp.'],
            ] as $i => [$title, $text])
                <li class="relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-100 text-lg font-extrabold text-brand-700">{{ $i + 1 }}</span>
                    <h3 class="mt-4 font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ KALENDER & BOOKING ============ --}}
<section id="booking" class="bg-slate-50 py-20">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Jadwal & Booking</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 sm:text-4xl">Cek ketersediaan lalu pesan</h2>
            <p class="mt-3 text-slate-600">Kapasitas studio 12 jam per hari (08.00–20.00 WIB). Pilih tanggal untuk melihat sisa jam secara real-time.</p>
        </div>

        @if ($packages->isEmpty())
            <p class="mt-10 text-center text-slate-500">Booking belum dapat dilakukan karena paket belum tersedia.</p>
        @else
        @if ($errors->any())
            <div class="mx-auto mt-8 max-w-3xl rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p class="font-semibold">Booking belum berhasil dikirim. Mohon periksa:</p>
                <ul class="mt-2 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form id="bookingForm" action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data" class="mt-10 space-y-6">
            @csrf
            <input type="hidden" name="package_id" id="f_package_id" value="{{ old('package_id', $selectedPackageId) }}">
            <input type="hidden" name="event_date" id="f_event_date" value="{{ old('event_date') }}">
            <input type="hidden" name="start_time" id="f_start_time" value="{{ old('start_time') }}">

            {{-- STEP 1: PAKET --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="flex items-center gap-3 text-lg font-bold text-slate-900">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-slate-900 text-sm text-white">1</span> Pilih paket
                </h3>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" id="packageChips">
                    @foreach ($packages as $p)
                        <button type="button" data-pkg-chip="{{ $p->id }}"
                                class="pkg-chip rounded-xl border border-slate-200 bg-white p-3.5 text-left transition hover:border-brand-400">
                            <span class="block text-sm font-bold text-slate-900">{{ $p->name }}</span>
                            <span class="mt-1 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $p->duration_hours }} jam · {{ $catLabel[$p->category] ?? $p->category }}</span>
                                <span class="font-bold text-brand-700">{{ $p->price_formatted }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- STEP 2: KALENDER + SLOT --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="flex items-center gap-3 text-lg font-bold text-slate-900">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-slate-900 text-sm text-white">2</span> Pilih tanggal & jam
                </h3>

                <div class="mt-5 grid gap-6 lg:grid-cols-5">
                    {{-- Kalender --}}
                    <div class="lg:col-span-3">
                        <div class="mb-3 flex items-center justify-between">
                            <button type="button" id="calPrev" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40" aria-label="Bulan sebelumnya">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <p id="calTitle" class="text-base font-bold text-slate-900">—</p>
                            <button type="button" id="calNext" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40" aria-label="Bulan berikutnya">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-500">
                            @foreach (['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)<div class="py-1">{{ $d }}</div>@endforeach
                        </div>

                        <div class="relative mt-1">
                            <div id="calGrid" class="grid grid-cols-7 gap-1"></div>
                            <div id="calLoading" class="absolute inset-0 hidden place-items-center rounded-lg bg-white/75 text-sm font-medium text-slate-600">Memuat jadwal…</div>
                            <div id="calError" class="absolute inset-0 hidden place-items-center rounded-lg bg-white/90 text-center text-sm text-red-700">
                                <div>
                                    <p>Gagal memuat jadwal.</p>
                                    <button type="button" id="calRetry" class="mt-2 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">Coba lagi</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-slate-600">
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-emerald-200"></i> Tersedia</span>
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-amber-200"></i> Terbatas</span>
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-rose-200"></i> Penuh / tidak muat</span>
                            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-slate-200"></i> Tidak tersedia</span>
                        </div>
                    </div>

                    {{-- Slot --}}
                    <div class="lg:col-span-2">
                        <div id="slotPanel" class="min-h-[14rem] rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4"></div>
                        @error('start_time')<p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                        @error('event_date')<p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- STEP 3: DATA + PEMBAYARAN --}}
            <div class="grid gap-6 lg:grid-cols-5">
                <div class="space-y-6 lg:col-span-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h3 class="flex items-center gap-3 text-lg font-bold text-slate-900">
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-slate-900 text-sm text-white">3</span> Data pemesan
                        </h3>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="customer_name" class="mb-1 block text-sm font-semibold text-slate-700">Nama lengkap <span class="text-red-500">*</span></label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="100" class="{{ $input }}" placeholder="Nama sesuai identitas">
                                @error('customer_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="customer_phone" class="mb-1 block text-sm font-semibold text-slate-700">No. WhatsApp <span class="text-red-500">*</span></label>
                                <input type="tel" inputmode="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required class="{{ $input }}" placeholder="08123456789">
                                @error('customer_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="customer_email" class="mb-1 block text-sm font-semibold text-slate-700">Email <span class="font-normal text-slate-400">(opsional)</span></label>
                                <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" class="{{ $input }}" placeholder="nama@email.com">
                                @error('customer_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="location" class="mb-1 block text-sm font-semibold text-slate-700">Lokasi acara <span class="font-normal text-slate-400">(opsional)</span></label>
                                <input type="text" id="location" name="location" value="{{ old('location') }}" maxlength="255" class="{{ $input }}" placeholder="Nama gedung / alamat lokasi">
                                @error('location')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="notes" class="mb-1 block text-sm font-semibold text-slate-700">Catatan tambahan <span class="font-normal text-slate-400">(opsional)</span></label>
                                <textarea id="notes" name="notes" rows="3" maxlength="1000" class="{{ $input }}" placeholder="Konsep, tema, permintaan khusus…">{{ old('notes') }}</textarea>
                                @error('notes')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h3 class="flex items-center gap-3 text-lg font-bold text-slate-900">
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-slate-900 text-sm text-white">4</span> Pembayaran DP
                        </h3>

                        <div class="mt-5 rounded-xl bg-slate-900 p-5 text-white">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Transfer ke rekening</p>
                            <p class="mt-1 text-lg font-bold">{{ $bank['name'] }}</p>
                            <div class="mt-1 flex flex-wrap items-center gap-3">
                                <p class="font-mono text-2xl font-extrabold tracking-wider text-brand-300">{{ $bank['account'] }}</p>
                                <button type="button" data-copy="{{ $bank['account'] }}" class="rounded-md bg-white/10 px-2.5 py-1 text-xs font-semibold hover:bg-white/20">Salin</button>
                            </div>
                            <p class="mt-1 text-sm text-slate-300">a.n. {{ $bank['holder'] }}</p>
                        </div>

                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="payment_amount" class="mb-1 block text-sm font-semibold text-slate-700">Nominal transfer</label>
                                <div class="flex">
                                    <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 px-3 text-sm font-semibold text-slate-500">Rp</span>
                                    <input type="number" id="payment_amount" name="payment_amount" min="0" step="1000" value="{{ old('payment_amount') }}" class="{{ $input }} rounded-l-none">
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Otomatis terisi DP {{ $dp }}% dari harga paket. Ubah jika nominal transfer Anda berbeda.</p>
                                @error('payment_amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="bank_name" class="mb-1 block text-sm font-semibold text-slate-700">Bank pengirim <span class="font-normal text-slate-400">(opsional)</span></label>
                                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" maxlength="50" class="{{ $input }}" placeholder="BRI, Mandiri, dll.">
                            </div>
                            <div>
                                <label for="account_name" class="mb-1 block text-sm font-semibold text-slate-700">Nama pemilik rekening <span class="font-normal text-slate-400">(opsional)</span></label>
                                <input type="text" id="account_name" name="account_name" value="{{ old('account_name') }}" maxlength="100" class="{{ $input }}">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="payment_proof" class="mb-1 block text-sm font-semibold text-slate-700">Bukti pembayaran <span class="text-red-500">*</span></label>
                                <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf" required
                                       class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-slate-900 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-600">
                                <p class="mt-1 text-xs text-slate-500">JPG, PNG, WEBP, atau PDF. Maksimal 4 MB.</p>
                                <img id="proofPreview" alt="Pratinjau bukti pembayaran" class="mt-3 hidden max-h-48 rounded-lg border border-slate-200">
                                @error('payment_proof')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RINGKASAN --}}
                <aside class="lg:col-span-2">
                    <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h3 class="text-lg font-bold text-slate-900">Ringkasan booking</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Paket</dt><dd id="sumPackage" class="text-right font-semibold text-slate-900">—</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Durasi</dt><dd id="sumDuration" class="text-right font-semibold text-slate-900">—</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal</dt><dd id="sumDate" class="text-right font-semibold text-slate-900">Belum dipilih</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Jam</dt><dd id="sumTime" class="text-right font-semibold text-slate-900">Belum dipilih</dd></div>
                            <div class="flex justify-between gap-4 border-t border-slate-100 pt-3"><dt class="text-slate-500">Total harga</dt><dd id="sumTotal" class="text-right text-base font-extrabold text-brand-700">—</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">DP ({{ $dp }}%)</dt><dd id="sumDp" class="text-right font-semibold text-slate-900">—</dd></div>
                        </dl>

                        @if (config('services.turnstile.site_key'))
                            <div class="mt-4">
                                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"></div>
                                @error('cf-turnstile-response')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div id="clientErrors" class="mt-4 hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800" role="alert"></div>

                        <button type="submit" id="submitBtn"
                                class="mt-5 w-full rounded-lg bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-60">
                            Kirim Booking
                        </button>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            @if (config('booking.hold_pending', true))
                                Jam yang Anda pilih ditahan sementara selama menunggu verifikasi admin.
                            @endif
                            Booking dinyatakan pasti setelah dikonfirmasi admin via WhatsApp.
                        </p>
                    </div>
                </aside>
            </div>
        </form>
        @endif
    </div>
</section>

{{-- ============ KONTAK ============ --}}
<section id="kontak" class="py-20">
    <div class="mx-auto grid max-w-6xl items-stretch gap-8 px-4 lg:grid-cols-2">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-600">Kontak & Lokasi</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Kunjungi atau hubungi kami</h2>
            <ul class="mt-6 space-y-4 text-slate-700">
                <li class="flex gap-3"><span class="mt-0.5 text-brand-600">📍</span><span>{{ $studio['address'] }}</span></li>
                <li class="flex gap-3"><span class="mt-0.5 text-brand-600">📞</span><span>{{ $studio['phone'] }}</span></li>
                <li class="flex gap-3"><span class="mt-0.5 text-brand-600">✉️</span><span>{{ $studio['email'] }}</span></li>
                <li class="flex gap-3"><span class="mt-0.5 text-brand-600">🕗</span><span>{{ $studio['hours'] }}</span></li>
                <li class="flex gap-3"><span class="mt-0.5 text-brand-600">📷</span>
                    <a class="font-medium hover:text-brand-700" target="_blank" rel="noopener" href="https://instagram.com/{{ $studio['instagram'] }}">{{ '@'.$studio['instagram'] }}</a>
                </li>
            </ul>
            <a href="https://wa.me/{{ preg_replace('/\D/', '', config('booking.admin_whatsapp')) }}" target="_blank" rel="noopener"
               class="mt-8 inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-600">
                Chat WhatsApp Admin
            </a>
        </div>
        <div class="min-h-[18rem] overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
            <iframe title="Peta lokasi studio" class="h-full min-h-[18rem] w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q={{ urlencode($studio['address']) }}&output=embed"></iframe>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@if (config('services.turnstile.site_key'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endif
<script>
    window.BOOKING_CFG = {!! json_encode([
        'api'               => route('api.availability'),
        'dpPercent'         => (int) config('booking.dp_percent', 50),
        'maxMonthsAhead'    => 12,
        'selectedPackageId' => (int) $selectedPackageId,
        'packages'          => $packagesData,
        'old'               => [
            'event_date'     => old('event_date'),
            'start_time'     => old('start_time'),
            'payment_amount' => old('payment_amount'),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
</script>
@verbatim
<script>
(() => {
    const CFG = window.BOOKING_CFG;
    const $  = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => [...r.querySelectorAll(s)];

    /* ---------- util ---------- */
    const MONTHS = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const pad = n => String(n).padStart(2, '0');
    const ymd = (y, m, d) => `${y}-${pad(m)}-${pad(d)}`;
    const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const fmtH = n => String(Math.round(Number(n) * 100) / 100).replace('.', ',');
    const longDate = s => {
        const [y, m, d] = s.split('-').map(Number);
        return new Date(y, m - 1, d).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    };
    const swap = (el, on, off) => { el.classList.remove(...off.split(' ')); el.classList.add(...on.split(' ')); };

    /* ---------- filter katalog (jalan walau tidak ada paket) ---------- */
    $$('.filter-btn').forEach(btn => btn.addEventListener('click', () => {
        const f = btn.dataset.filter;
        $$('.filter-btn').forEach(b => swap(b,
            b === btn ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-300 bg-white text-slate-700',
            b === btn ? 'border-slate-300 bg-white text-slate-700' : 'border-slate-900 bg-slate-900 text-white'));
        $$('.package-card').forEach(c => c.classList.toggle('hidden', f !== 'all' && c.dataset.cat !== f));
    }));

    /* ---------- salin nomor rekening ---------- */
    $$('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
        const text = btn.dataset.copy;
        try { await navigator.clipboard.writeText(text); }
        catch { const t = document.createElement('textarea'); t.value = text; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); }
        const old = btn.textContent; btn.textContent = 'Tersalin ✓';
        setTimeout(() => btn.textContent = old, 1500);
    }));

    if (!CFG.packages.length || !$('#bookingForm')) return;

    /* ---------- state ---------- */
    const now = new Date();
    const state = {
        pkg: null, year: now.getFullYear(), month: now.getMonth() + 1,
        days: {}, date: null, dayInfo: null, slots: [], slot: null,
        reqMonth: 0, reqDay: 0, dpDirty: !!CFG.old.payment_amount,
    };
    const nowIdx = now.getFullYear() * 12 + now.getMonth();

    /* ---------- elemen ---------- */
    const el = {
        grid: $('#calGrid'), title: $('#calTitle'), prev: $('#calPrev'), next: $('#calNext'),
        loading: $('#calLoading'), error: $('#calError'), retry: $('#calRetry'), slotPanel: $('#slotPanel'),
        fPkg: $('#f_package_id'), fDate: $('#f_event_date'), fTime: $('#f_start_time'),
        amount: $('#payment_amount'), form: $('#bookingForm'), submit: $('#submitBtn'), errs: $('#clientErrors'),
    };

    /* ---------- paket ---------- */
    function selectPackage(id, opts = {}) {
        const pkg = CFG.packages.find(p => p.id === Number(id));
        if (!pkg) return;
        const changed = !state.pkg || state.pkg.id !== pkg.id;
        state.pkg = pkg;
        el.fPkg.value = pkg.id;

        $$('[data-pkg-chip]').forEach(chip => {
            const on = Number(chip.dataset.pkgChip) === pkg.id;
            swap(chip,
                on ? 'border-brand-500 bg-brand-50 ring-2 ring-brand-500' : 'border-slate-200 bg-white',
                on ? 'border-slate-200 bg-white' : 'border-brand-500 bg-brand-50 ring-2 ring-brand-500');
        });

        if (changed) {
            state.date = null; state.slot = null; state.slots = []; state.dayInfo = null;
            syncHidden();
            renderSlotPanel('idle');
            if (!state.dpDirty) setDefaultDp();
            loadMonth();
        }
        updateSummary();
        if (opts.scroll) $('#booking').scrollIntoView({ behavior: 'smooth' });
    }

    function setDefaultDp() {
        el.amount.value = Math.round(state.pkg.price * CFG.dpPercent / 100);
    }

    function syncHidden() {
        el.fDate.value = state.date || '';
        el.fTime.value = state.slot ? state.slot.start : '';
    }

    function updateSummary() {
        const p = state.pkg;
        $('#sumPackage').textContent  = p ? p.name : '—';
        $('#sumDuration').textContent = p ? `${p.duration_hours} jam` : '—';
        $('#sumDate').textContent     = state.date ? longDate(state.date) : 'Belum dipilih';
        $('#sumTime').textContent     = state.slot ? `${state.slot.start} – ${state.slot.end} WIB` : 'Belum dipilih';
        $('#sumTotal').textContent    = p ? rupiah(p.price) : '—';
        $('#sumDp').textContent       = p ? rupiah(p.price * CFG.dpPercent / 100) : '—';
    }

    /* ---------- kalender ---------- */
    function calState(mode) {
        el.loading.classList.toggle('hidden', mode !== 'loading');
        el.loading.classList.toggle('grid', mode === 'loading');
        el.error.classList.toggle('hidden', mode !== 'error');
        el.error.classList.toggle('grid', mode === 'error');
    }

    async function loadMonth() {
        const token = ++state.reqMonth;
        calState('loading');
        renderCalendar();
        try {
            const res = await fetch(`${CFG.api}?package_id=${state.pkg.id}&month=${state.year}-${pad(state.month)}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            const json = await res.json();
            if (token !== state.reqMonth) return;
            state.days = Object.fromEntries(json.data.map(d => [d.date, d]));
            calState('ok');
            renderCalendar();
        } catch (e) {
            if (token === state.reqMonth) calState('error');
        }
    }

    const CELL = {
        available: 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100 cursor-pointer',
        limited:   'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100 cursor-pointer',
        full:      'bg-rose-50 text-rose-400 border-rose-100 cursor-not-allowed',
        closed:    'bg-slate-100 text-slate-300 border-transparent cursor-not-allowed',
    };

    function renderCalendar() {
        const { year, month } = state;
        el.title.textContent = `${MONTHS[month - 1]} ${year}`;
        const idx = year * 12 + (month - 1);
        el.prev.disabled = idx <= nowIdx;
        el.next.disabled = idx >= nowIdx + CFG.maxMonthsAhead;

        const first = new Date(year, month - 1, 1);
        const offset = (first.getDay() + 6) % 7; // Senin = 0
        const total = new Date(year, month, 0).getDate();
        let html = '';
        for (let i = 0; i < offset; i++) html += '<div></div>';

        for (let d = 1; d <= total; d++) {
            const ds = ymd(year, month, d);
            const info = state.days[ds];
            const status = info ? info.status : 'closed';
            const enabled = info && info.fits && (status === 'available' || status === 'limited');
            const selected = state.date === ds;
            let label = '';
            if (info && enabled) label = `${fmtH(info.remaining_hours)}j`;
            else if (info && status === 'full') label = 'Penuh';

            const cls = selected ? 'bg-slate-900 text-white border-slate-900 ring-2 ring-brand-400' : (CELL[status] || CELL.closed);
            const title = info && status === 'full' ? 'Penuh atau tidak muat untuk durasi paket' : (enabled ? `Sisa ${fmtH(info.remaining_hours)} jam` : 'Tidak tersedia');
            html += `<button type="button" ${enabled ? `data-date="${ds}"` : 'disabled'} title="${title}"
                        class="flex aspect-square flex-col items-center justify-center rounded-lg border text-center transition ${cls}">
                        <span class="text-sm font-bold leading-none">${d}</span>
                        <span class="mt-1 text-[10px] leading-none opacity-80">${label}</span>
                     </button>`;
        }
        el.grid.innerHTML = html;
    }

    el.grid.addEventListener('click', e => {
        const b = e.target.closest('[data-date]');
        if (b) selectDate(b.dataset.date);
    });
    el.prev.addEventListener('click', () => shiftMonth(-1));
    el.next.addEventListener('click', () => shiftMonth(1));
    el.retry.addEventListener('click', loadMonth);

    function shiftMonth(delta) {
        const d = new Date(state.year, state.month - 1 + delta, 1);
        state.year = d.getFullYear(); state.month = d.getMonth() + 1;
        loadMonth();
    }

    /* ---------- slot ---------- */
    async function selectDate(ds, preferStart = null) {
        state.date = ds; state.slot = null; state.slots = []; state.dayInfo = null;
        syncHidden(); renderCalendar(); renderSlotPanel('loading'); updateSummary();

        const token = ++state.reqDay;
        try {
            const res = await fetch(`${CFG.api}?package_id=${state.pkg.id}&date=${ds}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            const json = await res.json();
            if (token !== state.reqDay) return;
            state.dayInfo = json.data;
            state.slots = json.data.slots || [];
            if (preferStart) state.slot = state.slots.find(s => s.start === preferStart) || null;
            syncHidden(); renderSlotPanel('ok'); updateSummary();
        } catch (e) {
            if (token === state.reqDay) renderSlotPanel('error');
        }
    }

    function renderSlotPanel(mode) {
        const box = el.slotPanel;
        if (mode === 'idle') {
            box.innerHTML = `<div class="grid h-full min-h-[11rem] place-items-center text-center text-sm text-slate-500">
                <p>Klik tanggal pada kalender<br>untuk melihat sisa jam & slot tersedia.</p></div>`;
            return;
        }
        if (mode === 'loading') {
            box.innerHTML = `<div class="grid h-full min-h-[11rem] place-items-center text-sm text-slate-500">Memuat slot…</div>`;
            return;
        }
        if (mode === 'error') {
            box.innerHTML = `<div class="grid h-full min-h-[11rem] place-items-center text-center text-sm text-red-700">
                <div><p>Gagal memuat slot.</p><button type="button" data-retry-day class="mt-2 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">Coba lagi</button></div></div>`;
            return;
        }

        const d = state.dayInfo;
        const used = Number(d.used_hours), cap = Number(d.capacity_hours);
        const pct = Math.min(100, Math.round(used / cap * 100));
        let html = `
            <p class="text-sm font-bold text-slate-900">${longDate(state.date)}</p>
            <div class="mt-3">
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Terpakai ${fmtH(used)} jam</span>
                    <span class="font-semibold text-emerald-700">Sisa ${fmtH(d.remaining_hours)} dari ${cap} jam</span>
                </div>
                <div class="mt-1 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-brand-500" style="width:${pct}%"></div></div>
            </div>
            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Pilih jam mulai (${state.pkg.duration_hours} jam)</p>`;

        if (!state.slots.length) {
            html += `<p class="mt-3 rounded-lg bg-rose-50 p-3 text-sm text-rose-700">Tidak ada slot yang muat untuk durasi paket ini. Silakan pilih tanggal lain.</p>`;
        } else {
            html += `<div class="mt-2 grid grid-cols-2 gap-2">`;
            for (const s of state.slots) {
                const on = state.slot && state.slot.start === s.start;
                html += `<button type="button" data-slot="${s.start}"
                    class="rounded-lg border px-2 py-2 text-sm font-semibold transition ${on
                        ? 'border-slate-900 bg-slate-900 text-white'
                        : 'border-slate-300 bg-white text-slate-800 hover:border-brand-500 hover:bg-brand-50'}">${s.start} – ${s.end}</button>`;
            }
            html += `</div>`;
        }
        box.innerHTML = html;
    }

    el.slotPanel.addEventListener('click', e => {
        const retry = e.target.closest('[data-retry-day]');
        if (retry && state.date) return selectDate(state.date);
        const b = e.target.closest('[data-slot]');
        if (!b) return;
        state.slot = state.slots.find(s => s.start === b.dataset.slot) || null;
        syncHidden(); renderSlotPanel('ok'); updateSummary();
        el.errs.classList.add('hidden');
    });

    /* ---------- event paket ---------- */
    $$('[data-pkg-chip]').forEach(c => c.addEventListener('click', () => selectPackage(c.dataset.pkgChip)));
    $$('[data-choose-package]').forEach(b => b.addEventListener('click', () => selectPackage(b.dataset.choosePackage, { scroll: true })));
    el.amount.addEventListener('input', () => { state.dpDirty = true; });

    /* ---------- pratinjau bukti bayar ---------- */
    $('#payment_proof').addEventListener('change', e => {
        const f = e.target.files[0], img = $('#proofPreview');
        if (f && f.type.startsWith('image/')) { img.src = URL.createObjectURL(f); img.classList.remove('hidden'); }
        else { img.classList.add('hidden'); img.removeAttribute('src'); }
    });

    /* ---------- submit ---------- */
    el.form.addEventListener('submit', e => {
        const errors = [];
        if (!state.pkg)  errors.push('Pilih paket terlebih dahulu.');
        if (!state.date) errors.push('Pilih tanggal pada kalender.');
        else if (!state.slot) errors.push('Pilih jam mulai pada daftar slot.');
        const file = $('#payment_proof').files[0];
        if (file && file.size > 4 * 1024 * 1024) errors.push('Ukuran bukti pembayaran maksimal 4 MB.');

        if (errors.length) {
            e.preventDefault();
            el.errs.innerHTML = errors.map(m => `<p>• ${m}</p>`).join('');
            el.errs.classList.remove('hidden');
            if (!state.date || !state.slot) $('#booking').scrollIntoView({ behavior: 'smooth' });
            return;
        }
        el.errs.classList.add('hidden');
        el.submit.disabled = true;
        el.submit.textContent = 'Mengirim booking…';
    });
    window.addEventListener('pageshow', () => { el.submit.disabled = false; el.submit.textContent = 'Kirim Booking'; });

    /* ---------- init (termasuk pemulihan old input) ---------- */
    if (CFG.old.event_date) {
        const [y, m] = CFG.old.event_date.split('-').map(Number);
        if (y && m) { state.year = y; state.month = m; }
    }
    selectPackage(CFG.selectedPackageId);
    renderSlotPanel('idle');
    if (CFG.old.event_date) selectDate(CFG.old.event_date, CFG.old.start_time);
})();
</script>
@endverbatim
@endpush