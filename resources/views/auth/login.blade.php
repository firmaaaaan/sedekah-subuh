<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="flex min-h-screen items-center justify-center bg-gradient-to-br from-emerald-950 via-emerald-900 to-stone-900 px-4 py-10 font-sans text-stone-800 antialiased">

    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-2.5">
            <span
                class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-lg font-extrabold text-white shadow-lg">S</span>
            <span class="text-xl font-extrabold text-white">{{ config('app.name') }}</span>
        </a>

        <div class="rounded-3xl border border-white/10 bg-white p-6 shadow-2xl sm:p-8">
            <h1 class="text-lg font-extrabold text-stone-900">Masuk Halaman Admin</h1>
            <p class="mt-1 text-sm text-stone-500">Kelola verifikasi dana, penyaluran, dan pengaturan.</p>

            @if ($errors->any())
                <div
                    class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="label" for="email">Email</label>
                    <input class="input" type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="admin@sedekahsubuh.id" required autofocus autocomplete="username">
                </div>

                <div>
                    <label class="label" for="password">Password</label>
                    <input class="input" type="password" id="password" name="password"
                        placeholder="••••••••" required autocomplete="current-password">
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm font-semibold text-stone-600">
                    <input type="checkbox" name="remember" value="1"
                        class="h-4 w-4 rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
                    Ingat saya
                </label>

                <button type="submit" class="btn-primary w-full">Masuk</button>
            </form>

            <div class="mt-5 rounded-xl bg-stone-50 px-4 py-3 text-center text-xs leading-relaxed text-stone-500">
                <strong class="text-stone-700">Akun demo:</strong> admin@sedekahsubuh.id · password
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-emerald-200/70">
            <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-white">← Kembali ke situs
                publik</a>
        </p>
    </div>
</body>

</html>
