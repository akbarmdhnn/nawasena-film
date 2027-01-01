<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · Admin {{ config('booking.studio.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                colors: { brand: { 50: '#fffbeb', 100: '#fef3c7', 200: '#fde68a', 300: '#fcd34d', 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706', 700: '#b45309', 800: '#92400e', 900: '#78350f' } },
            } },
        };
    </script>
    @stack('head')
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">
@php
    // 1 query ringan untuk badge sidebar.
    $pendingCount = \App\Models\Booking::where('status', 'pending_review')->count();
    $nav = [
        ['admin.dashboard',       'admin',            '📊', 'Dashboard'],
        ['admin.bookings.index',  'admin/pesanan*',   '🗂️', 'Pesanan'],
        ['admin.schedule.index',  'admin/jadwal*',    '📅', 'Jadwal & Blokir'],
        ['admin.paket.index',     'admin/paket*',     '📦', 'Paket'],
        ['admin.portofolio.index','admin/portofolio*','🖼️', 'Portofolio'],
    ];
@endphp

<div class="min-h-screen lg:flex">
    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full transform flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0">
        <div class="border-b border-slate-800 px-5 py-5">
            <p class="text-lg font-extrabold text-white">{{ config('booking.studio.name') }}</p>
            <p class="text-xs text-brand-300">Panel Admin</p>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm font-medium">
            @foreach ($nav as [$route, $pattern, $icon, $label])
                @php $active = request()->is($pattern); @endphp
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ $active ? 'bg-brand-500 text-slate-900' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span>{{ $icon }}</span>
                    <span class="flex-1">{{ $label }}</span>
                    @if ($route === 'admin.bookings.index' && $pendingCount > 0)
                        <span class="rounded-full bg-red-500 px-2 py-0.5 text-[11px] font-bold text-white">{{ $pendingCount }}</span>
                    @endif
                </a>
            @endforeach
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-slate-800 hover:text-white">
                <span>🌐</span><span>Lihat situs</span>
            </a>
        </nav>

        <div class="border-t border-slate-800 p-4">
            <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
            <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-3"
                  data-confirm
                  data-confirm-title="Keluar dari Panel Admin?"
                  data-confirm-message="Sesi admin Anda akan diakhiri."
                  data-confirm-label="Ya, keluar"
                  data-confirm-variant="danger">
                @csrf
                <button class="w-full rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold text-white hover:bg-red-600">Keluar</button>
            </form>
        </div>
    </aside>
    <div id="overlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

    {{-- Konten --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-slate-200 bg-white px-4 py-3">
            <button id="sidebarToggle" type="button" aria-label="Menu" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 lg:hidden">☰</button>
            <h1 class="text-lg font-extrabold text-slate-900">@yield('heading', 'Dashboard')</h1>
        </header>

        <main class="w-full flex-1 p-4 sm:p-6">
            <div class="mx-auto max-w-7xl space-y-4">
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('success') }}</div>
                @endif
                @if (session('warning'))
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900" role="alert">{{ session('warning') }}</div>
                @endif
                @if (session('error'))
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                        <p class="font-semibold">Periksa kembali isian Anda:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Modal Konfirmasi Global (menggantikan window.confirm bawaan browser) --}}
<div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
    <div id="confirmBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[2px]"></div>
    <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <h2 id="confirmTitle" class="text-lg font-extrabold text-slate-900">Konfirmasi tindakan</h2>
        <p id="confirmMessage" class="mt-2 text-sm leading-relaxed text-slate-600">Apakah Anda yakin ingin melanjutkan?</p>
        <div class="mt-6 flex justify-end gap-2.5">
            <button type="button" id="confirmCancel"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <button type="button" id="confirmOk"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">
                Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        var sb = document.getElementById('sidebar'), ov = document.getElementById('overlay');
        function toggle(open) {
            sb.classList.toggle('-translate-x-full', !open);
            ov.classList.toggle('hidden', !open);
        }
        document.getElementById('sidebarToggle').addEventListener('click', function () { toggle(sb.classList.contains('-translate-x-full')); });
        ov.addEventListener('click', function () { toggle(false); });

        // Global Confirm Modal
        var modal = document.getElementById('confirmModal');
        var backdrop = document.getElementById('confirmBackdrop');
        var titleEl = document.getElementById('confirmTitle');
        var msgEl = document.getElementById('confirmMessage');
        var cancelBtn = document.getElementById('confirmCancel');
        var okBtn = document.getElementById('confirmOk');
        var pendingForm = null;

        var VARIANTS = {
            danger:  'bg-red-600 hover:bg-red-700 text-white',
            success: 'bg-emerald-600 hover:bg-emerald-700 text-white',
            primary: 'bg-slate-900 hover:bg-brand-600 text-white',
        };

        function openModal(form) {
            pendingForm = form;
            titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
            msgEl.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan?';
            okBtn.textContent = form.dataset.confirmLabel || 'Lanjutkan';

            var variant = form.dataset.confirmVariant || 'primary';
            okBtn.className = 'rounded-lg px-4 py-2 text-sm font-bold ' + (VARIANTS[variant] || VARIANTS.primary);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            okBtn.focus();
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingForm = null;
        }

        document.addEventListener('submit', function (e) {
            var form = e.target.closest('form[data-confirm]');
            if (!form) return;
            if (form.dataset.confirmed === '1') {
                delete form.dataset.confirmed;
                return;
            }
            e.preventDefault();
            openModal(form);
        }, true);

        okBtn.addEventListener('click', function () {
            if (!pendingForm) return;
            var form = pendingForm;
            closeModal();
            form.dataset.confirmed = '1';
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });

        cancelBtn.addEventListener('click', closeModal);
        backdrop.addEventListener('click', closeModal);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
@stack('scripts')
</body>
</html>