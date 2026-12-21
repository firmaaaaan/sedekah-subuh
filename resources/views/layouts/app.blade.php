<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name') . ' — Sedekah Transparan Tiap Subuh')</title>
    <meta name="description"
        content="Sedekah Subuh transparan: donasi via QRIS atau transfer bank, pantau dana masuk dan penyalurannya secara terbuka.">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans text-slate-800 antialiased">

    <header class="no-print sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 sm:px-6">
            <a href="#beranda" class="flex shrink-0 items-center gap-2.5">
                <span
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-sm font-extrabold text-white shadow-md shadow-emerald-600/25">🌿</span>
                <span class="text-base font-extrabold tracking-tight text-slate-900 sm:text-lg">
                    {{ $settings['program_name'] ?? config('app.name') }}</span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex">
                <a href="#beranda"
                    class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Tentang
                    Kami</a>
                <a href="#sedekah"
                    class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Program</a>
                <a href="#laporan"
                    class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Laporan
                    Transparansi</a>
                <a href="#kontak"
                    class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Hubungi
                    Admin</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <div
                    class="hidden rounded-xl border border-emerald-100 bg-emerald-50 px-3.5 py-2 text-center leading-tight md:block">
                    <p class="text-[11px] font-extrabold text-emerald-800">🕐 Jadwal Subuh:
                        {{ $settings['subuh_time'] ?? '04:35' }} WIB</p>
                    <p class="text-[10px] font-semibold text-emerald-600">Countdown:
                        <span class="tabular-nums"
                            data-countdown-subuh="{{ $settings['subuh_time'] ?? '04:35' }}">--:--:--</span>
                        Menuju Subuh</p>
                </div>

                <a href="#sedekah"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-emerald-600/25 transition hover:bg-emerald-700 sm:text-sm">
                    Sedekah Sekarang
                </a>

                <details class="relative lg:hidden">
                    <summary
                        class="grid h-10 w-10 cursor-pointer list-none place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            viewBox="0 0 24 24">
                            <line x1="4" y1="6" x2="20" y2="6" />
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <line x1="4" y1="18" x2="20" y2="18" />
                        </svg>
                    </summary>
                    <div
                        class="absolute right-0 top-12 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="#beranda" onclick="this.closest('details').open=false"
                            class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700">Tentang
                            Kami</a>
                        <a href="#sedekah" onclick="this.closest('details').open=false"
                            class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700">Program</a>
                        <a href="#laporan" onclick="this.closest('details').open=false"
                            class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700">Laporan
                            Transparansi</a>
                        <a href="#kontak" onclick="this.closest('details').open=false"
                            class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700">Hubungi
                            Admin</a>
                        <a href="{{ route('admin.login') }}" onclick="this.closest('details').open=false"
                            class="mt-1 block border-t border-slate-100 px-4 pt-3 pb-1 text-xs font-bold text-slate-400 transition hover:text-emerald-600">Login
                            Pengelola</a>
                    </div>
                </details>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="pointer-events-none fixed inset-x-0 top-20 z-50 flex justify-center px-4">
            <div data-toast
                class="pointer-events-auto flex max-w-md items-start gap-3 rounded-2xl border border-emerald-200 bg-white px-4 py-3.5 shadow-xl shadow-emerald-900/10">
                <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-full bg-emerald-100 text-sm">✓</span>
                <p class="text-sm font-semibold text-slate-700">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer id="kontak" class="no-print mt-16 bg-slate-900 text-slate-300">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <div class="grid gap-10 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span
                            class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-sm">🌿</span>
                        <span class="text-base font-extrabold text-white">
                            {{ $settings['program_name'] ?? 'Sedekah Subuh' }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-slate-400">
                        {{ $settings['motto'] ?? 'Sedikit setiap subuh, besar dampaknya bagi sesama.' }}
                    </p>
                    <p class="mt-4 text-xs text-slate-500">© {{ date('Y') }}
                        {{ $settings['program_name'] ?? 'Sedekah Subuh' }}.
                        Seluruh laporan bersifat terbuka.</p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Sekretariat</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        {{ $settings['address'] ?? '—' }}
                    </p>
                    @if (!empty($settings['whatsapp']))
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings['whatsapp']) }}" target="_blank"
                            rel="noopener"
                            class="mt-3 inline-flex items-center gap-2 rounded-lg bg-emerald-600/15 px-3 py-2 text-sm font-semibold text-emerald-400 transition hover:bg-emerald-600/25">
                            <span>💬</span> WhatsApp Admin
                        </a>
                    @endif
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Legalitas</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        {{ $settings['license'] ?? '—' }}
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('laporan.publik') }}" target="_blank" rel="noopener"
                            class="text-xs font-semibold text-slate-500 underline underline-offset-4 transition hover:text-slate-300">Laporan
                            Keuangan</a>
                        <a href="{{ route('admin.login') }}"
                            class="text-xs font-semibold text-slate-500 underline underline-offset-4 transition hover:text-slate-300">Login
                            Pengelola</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>
