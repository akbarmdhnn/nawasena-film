<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('booking.studio.name').' — Jasa Fotografer & Videografer')</title>
    <meta name="description" content="@yield('description', 'Booking fotografer & videografer profesional untuk prewedding, wedding, event, dan portrait. Cek jadwal & pesan online tanpa perlu akun.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#fffbeb', 100: '#fef3c7', 200: '#fde68a', 300: '#fcd34d', 400: '#fbbf24',
                            500: '#f59e0b', 600: '#d97706', 700: '#b45309', 800: '#92400e', 900: '#78350f',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        html { scroll-padding-top: 5rem; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('head')
</head>
<body class="bg-white font-sans text-slate-800 antialiased">
@php
    $studio = config('booking.studio');
    $home   = route('home');
    $waGeneral = 'https://wa.me/'.preg_replace('/\D/', '', config('booking.admin_whatsapp'))
                .'?text='.rawurlencode('Halo '.$studio['name'].', saya ingin bertanya tentang paket foto/video.');
@endphp

{{-- ============ NAVBAR ============ --}}
<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ $home }}" class="flex items-center gap-2 font-extrabold text-slate-900">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-slate-900 text-brand-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                </svg>
            </span>
            <span>{{ $studio['name'] }}</span>
        </a>

        <ul class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
            <li><a class="hover:text-brand-700" href="{{ $home }}#paket">Paket</a></li>
            <li><a class="hover:text-brand-700" href="{{ $home }}#portofolio">Portofolio</a></li>
            <li><a class="hover:text-brand-700" href="{{ $home }}#alur">Alur</a></li>
            <li><a class="hover:text-brand-700" href="{{ $home }}#booking">Jadwal</a></li>
            <li><a class="hover:text-brand-700" href="{{ $home }}#kontak">Kontak</a></li>
        </ul>

        <div class="flex items-center gap-2">
            <a href="{{ $home }}#booking"
               class="hidden rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 sm:inline-block">
                Booking Sekarang
            </a>
            <button type="button" id="navToggle" aria-label="Buka menu" aria-expanded="false"
                    class="grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-slate-700 md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </nav>

    <div id="navMobile" class="hidden border-t border-slate-200 bg-white md:hidden">
        <div class="mx-auto flex max-w-6xl flex-col px-4 py-2 text-sm font-medium text-slate-700">
            @foreach (['paket' => 'Paket', 'portofolio' => 'Portofolio', 'alur' => 'Alur Pemesanan', 'booking' => 'Jadwal & Booking', 'kontak' => 'Kontak'] as $id => $label)
                <a href="{{ $home }}#{{ $id }}" class="nav-m-link py-3">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

{{-- ============ FOOTER ============ --}}
<footer class="bg-slate-900 text-slate-300">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-3">
        <div>
            <p class="text-lg font-extrabold text-white">{{ $studio['name'] }}</p>
            <p class="mt-3 max-w-xs text-sm leading-relaxed text-slate-400">
                {{ $studio['tagline'] }}. Jasa fotografer & videografer profesional untuk setiap momen penting Anda.
            </p>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-white">Tautan</p>
            <ul class="mt-3 space-y-2 text-sm">
                <li><a class="hover:text-brand-300" href="{{ $home }}#paket">Katalog & Paket</a></li>
                <li><a class="hover:text-brand-300" href="{{ $home }}#portofolio">Portofolio</a></li>
                <li><a class="hover:text-brand-300" href="{{ $home }}#alur">Alur Pemesanan</a></li>
                <li><a class="hover:text-brand-300" href="{{ $home }}#booking">Cek Jadwal & Booking</a></li>
            </ul>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-white">Kontak</p>
            <ul class="mt-3 space-y-2 text-sm">
                <li>{{ $studio['address'] }}</li>
                <li>{{ $studio['phone'] }}</li>
                <li>{{ $studio['email'] }}</li>
                <li>{{ $studio['hours'] }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-800">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row">
            <p>© {{ now()->year }} {{ $studio['name'] }}. Seluruh hak cipta dilindungi.</p>
            @if (Route::has('admin.login'))
                <a href="{{ route('admin.login') }}" class="hover:text-slate-300">Login Admin</a>
            @endif
        </div>
    </div>
</footer>

{{-- Tombol WhatsApp mengambang --}}
<a href="{{ $waGeneral }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"
   class="fixed bottom-5 right-5 z-30 flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-emerald-600">
    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
    </svg>
    <span class="hidden sm:inline">Tanya Admin</span>
</a>

<script>
    (function () {
        const btn = document.getElementById('navToggle');
        const menu = document.getElementById('navMobile');
        btn.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.querySelectorAll('.nav-m-link').forEach(a => a.addEventListener('click', () => {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }));
    })();
</script>
@stack('scripts')
</body>
</html>