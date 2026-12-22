<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin · {{ config('booking.studio.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
            colors: { brand: { 300: '#fcd34d', 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706', 700: '#b45309' } },
        } } };
    </script>
</head>
<body class="grid min-h-screen place-items-center bg-slate-900 px-4 font-sans antialiased">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-2xl font-extrabold text-white">{{ config('booking.studio.name') }}</p>
            <p class="mt-1 text-sm text-brand-300">Panel Admin</p>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-xl sm:p-8">
            <h1 class="text-xl font-extrabold text-slate-900">Masuk</h1>
            <p class="mt-1 text-sm text-slate-500">Khusus pengelola studio.</p>

            @if (session('success'))
                <div class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Kata sandi</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya
                </label>
                <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-brand-700">Masuk</button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm"><a href="{{ route('home') }}" class="text-slate-400 hover:text-white">← Kembali ke situs</a></p>
    </div>
</body>
</html>