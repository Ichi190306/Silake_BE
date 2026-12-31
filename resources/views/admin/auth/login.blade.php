<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — Silake Be</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#08244b] via-[#0b5584] to-[#0d8a9e] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">
        <div class="text-center mb-7">
            <div class="w-16 h-16 rounded-2xl bg-sky-50 border border-sky-100 p-1.5 flex items-center justify-center mx-auto mb-3">
                <img src="{{ asset('images/logo-silake-be.png') }}" alt="Logo Silake Be" class="w-full h-full object-contain">
            </div>
            <h1 class="text-2xl font-extrabold text-[#0b2c5f]">Portal Admin Silake Be</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">Masuk untuk mengelola berita, layanan KB, dan pengaturan situs</p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       class="w-full px-4 py-3 rounded-xl border border-sky-200 text-sm text-[#0b2c5f] focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kata Sandi</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-sky-200 text-sm text-[#0b2c5f] focus:outline-none focus:ring-2 focus:ring-[#0d7a94]/40">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-sky-300 text-[#0b5584] focus:ring-[#0d7a94]">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('home') }}" class="text-[#0b5584] font-semibold hover:underline">Kembali ke Beranda</a>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#0b5584] to-[#0d8a9e] text-white font-bold text-sm shadow-lg hover:shadow-xl transition">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
