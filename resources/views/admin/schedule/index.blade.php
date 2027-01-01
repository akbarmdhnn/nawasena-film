@extends('admin.layouts.app')

@section('title', 'Jadwal & Blokir')
@section('heading', 'Jadwal & Blokir Slot')

@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30';
    $levelCls = [
        'free'    => 'bg-emerald-50 border-emerald-200 text-emerald-900 hover:bg-emerald-100',
        'partial' => 'bg-amber-50 border-amber-200 text-amber-900 hover:bg-amber-100',
        'full'    => 'bg-rose-100 border-rose-200 text-rose-900 hover:bg-rose-200',
    ];
    $fmtH = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, ',', ''), '0'), ',') ?: '0';
    $prev = $month->subMonth()->format('Y-m');
    $next = $month->addMonth()->format('Y-m');
    $formDate = old('block_date', $selected ?: $today);
    $mode = old('mode', 'full');
@endphp

<div class="grid gap-6 xl:grid-cols-3">
    {{-- ===== KALENDER ===== --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
        <div class="mb-4 flex items-center justify-between">
            <a href="{{ route('admin.schedule.index', ['bulan' => $prev]) }}" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 hover:bg-slate-50" aria-label="Bulan sebelumnya">‹</a>
            <h2 class="text-lg font-extrabold text-slate-900">{{ $month->locale('id')->translatedFormat('F Y') }}</h2>
            <a href="{{ route('admin.schedule.index', ['bulan' => $next]) }}" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 hover:bg-slate-50" aria-label="Bulan berikutnya">›</a>
        </div>

        <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-500">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $d)<div class="py-1">{{ $d }}</div>@endforeach
        </div>

        <div class="mt-1 grid grid-cols-7 gap-1">
            @foreach ($cells as $c)
                @if ($c === null)
                    <div></div>
                @else
                    <a href="{{ route('admin.schedule.index', ['bulan' => $month->format('Y-m'), 'tanggal' => $c['date']]) }}"
                       class="relative flex min-h-[4.5rem] flex-col justify-between rounded-lg border p-1.5 text-left transition sm:min-h-[5.5rem] {{ $levelCls[$c['level']] }} {{ $c['is_past'] ? 'opacity-60' : '' }} {{ $selected === $c['date'] ? 'ring-2 ring-slate-900' : '' }}">
                        <div class="flex items-start justify-between">
                            <span class="text-sm font-extrabold {{ $c['is_today'] ? 'grid h-6 w-6 place-items-center rounded-full bg-slate-900 text-white' : '' }}">{{ $c['day'] }}</span>
                            @if ($c['blocked'])<span title="Ada blokir" class="text-xs">🚫</span>@endif
                        </div>
                        <div class="text-[10px] leading-tight sm:text-[11px]">
                            <p class="font-semibold">{{ $fmtH($c['used']) }}/{{ $cap }}j</p>
                            @if ($c['pending'] || $c['approved'])
                                <p class="hidden sm:block">
                                    @if ($c['approved'])✔{{ $c['approved'] }} @endif
                                    @if ($c['pending'])⏳{{ $c['pending'] }}@endif
                                </p>
                            @endif
                        </div>
                    </a>
                @endif
            @endforeach
        </div>

        <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-slate-600">
            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-emerald-200"></i> Kosong</span>
            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-amber-200"></i> Terisi sebagian</span>
            <span class="flex items-center gap-1.5"><i class="h-3 w-3 rounded bg-rose-300"></i> Penuh / terblokir</span>
            <span>✔ approved · ⏳ pending · 🚫 ada blokir · angka = jam terpakai/kapasitas</span>
        </div>

        @if ($selected)
            <div class="mt-6 border-t border-slate-100 pt-5">
                <h3 class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($selected)->locale('id')->translatedFormat('l, d F Y') }}</h3>

                <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Booking aktif</p>
                <ul class="mt-1 divide-y divide-slate-100 text-sm">
                    @forelse ($selectedBookings as $b)
                        <li class="flex items-center justify-between gap-3 py-2">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="min-w-0 hover:underline">
                                <span class="font-semibold text-slate-900">{{ $b->customer_name }}</span>
                                <span class="text-xs text-slate-500"> · {{ $b->package->name }} · {{ $b->time_range }}</span>
                            </a>
                            @include('admin.partials.badge', ['color' => $b->status->color(), 'label' => $b->status->label()])
                        </li>
                    @empty
                        <li class="py-2 text-slate-500">Tidak ada booking aktif.</li>
                    @endforelse
                </ul>

                <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Blokir</p>
                <ul class="mt-1 divide-y divide-slate-100 text-sm">
                    @forelse ($selectedBlocks as $blk)
                        <li class="flex items-center justify-between gap-3 py-2">
                            <span><b>{{ $blk->is_full_day ? 'Sehari penuh' : substr($blk->start_time, 0, 5).'–'.substr($blk->end_time, 0, 5) }}</b>
                                <span class="text-xs text-slate-500">{{ $blk->reason ? '· '.$blk->reason : '' }}</span></span>
                            <form method="POST" action="{{ route('admin.schedule.blocks.destroy', $blk) }}"
                                  data-confirm
                                  data-confirm-title="Hapus blokir jadwal?"
                                  data-confirm-message="Blokir ini akan dihapus dan slot kembali terbuka."
                                  data-confirm-label="Ya, hapus"
                                  data-confirm-variant="danger">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </form>
                        </li>
                    @empty
                        <li class="py-2 text-slate-500">Tidak ada blokir.</li>
                    @endforelse
                </ul>
            </div>
        @endif
    </section>

    {{-- ===== FORM BLOKIR + DAFTAR ===== --}}
    <div class="space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Tambah blokir</h2>
            <p class="mt-1 text-xs text-slate-500">Blokir langsung mengurangi slot yang tampil di situs. Booking yang sudah ada tidak dibatalkan otomatis.</p>

            <form method="POST" action="{{ route('admin.schedule.blocks.store') }}" class="mt-4 space-y-3"
                  data-confirm
                  data-confirm-title="Simpan blokir jadwal?"
                  data-confirm-message="Slot pada tanggal atau rentang jam yang dipilih akan disembunyikan dari booking publik."
                  data-confirm-label="Ya, simpan blokir"
                  data-confirm-variant="primary">
                @csrf
                <div>
                    <label for="block_date" class="mb-1 block text-xs font-semibold text-slate-500">Tanggal</label>
                    <input type="date" id="block_date" name="block_date" value="{{ $formDate }}" min="{{ $today }}" required class="{{ $input }}">
                </div>

                <div class="flex gap-4 text-sm">
                    <label class="flex items-center gap-2"><input type="radio" name="mode" value="full" @checked($mode === 'full')> Sehari penuh</label>
                    <label class="flex items-center gap-2"><input type="radio" name="mode" value="range" @checked($mode === 'range')> Rentang jam</label>
                </div>

                <div id="rangeFields" class="grid grid-cols-2 gap-3 {{ $mode === 'range' ? '' : 'hidden' }}">
                    <div>
                        <label for="start_time" class="mb-1 block text-xs font-semibold text-slate-500">Mulai</label>
                        <select id="start_time" name="start_time" class="{{ $input }}">
                            @foreach ($hours as $h)<option value="{{ $h }}" @selected(old('start_time') === $h)>{{ $h }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label for="end_time" class="mb-1 block text-xs font-semibold text-slate-500">Selesai</label>
                        <select id="end_time" name="end_time" class="{{ $input }}">
                            @foreach ($hours as $h)<option value="{{ $h }}" @selected(old('end_time', $hours[count($hours) - 1]) === $h)>{{ $h }}</option>@endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="reason" class="mb-1 block text-xs font-semibold text-slate-500">Alasan (opsional)</label>
                    <input type="text" id="reason" name="reason" maxlength="255" value="{{ old('reason') }}" class="{{ $input }}" placeholder="Libur, maintenance alat, acara internal…">
                </div>

                <button class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-brand-600">Simpan blokir</button>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-100 px-5 py-4 font-bold text-slate-900">Blokir mendatang</h2>
            <ul class="max-h-96 divide-y divide-slate-100 overflow-y-auto text-sm">
                @forelse ($upcomingBlocks as $blk)
                    <li class="flex items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.schedule.index', ['bulan' => $blk->block_date->format('Y-m'), 'tanggal' => $blk->block_date->toDateString()]) }}" class="font-semibold text-slate-900 hover:underline">
                                {{ $blk->block_date->translatedFormat('D, d M Y') }}
                            </a>
                            <p class="truncate text-xs text-slate-500">
                                {{ $blk->is_full_day ? 'Sehari penuh' : substr($blk->start_time, 0, 5).'–'.substr($blk->end_time, 0, 5) }}{{ $blk->reason ? ' · '.$blk->reason : '' }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.schedule.blocks.destroy', $blk) }}"
                              data-confirm
                              data-confirm-title="Hapus blokir jadwal?"
                              data-confirm-message="Blokir pada {{ $blk->block_date->translatedFormat('d M Y') }} akan dihapus."
                              data-confirm-label="Ya, hapus"
                              data-confirm-variant="danger">
                            @csrf @method('DELETE')
                            <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-slate-500">Belum ada blokir.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var fields = document.getElementById('rangeFields');
        document.querySelectorAll('input[name="mode"]').forEach(function (r) {
            r.addEventListener('change', function () {
                fields.classList.toggle('hidden', r.value !== 'range' || !r.checked);
            });
        });
    })();
</script>
@endpush