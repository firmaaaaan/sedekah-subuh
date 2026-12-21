<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ $settings['program_name'] ?? config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">

    {{-- Sidebar --}}
    <aside id="admin-sidebar"
        class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 ease-out lg:translate-x-0 print:hidden">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-5">
            <span
                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-base font-extrabold text-white shadow-md shadow-emerald-600/25">S</span>
            <span class="leading-tight">
                <span class="block text-sm font-extrabold text-slate-900">
                    {{ $settings['program_name'] ?? 'Sedekah Subuh' }}</span>
                <span class="block text-[11px] font-medium text-slate-400">Dashboard Admin</span>
            </span>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            @php
                $menus = [
                    ['route' => 'admin.dashboard', 'label' => 'Ringkasan Utama', 'sub' => null, 'icon' => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>'],
                    ['route' => 'admin.donations.index', 'label' => 'Verifikasi Donasi', 'sub' => $pendingCount > 0 ? $pendingCount . ' Pending!' : null, 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>'],
                    ['route' => 'admin.disbursements.index', 'label' => 'Catat Penyaluran', 'sub' => null, 'icon' => '<path d="M22 2 11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/>'],
                    ['route' => 'admin.reports.index', 'label' => 'Laporan Keuangan', 'sub' => null, 'icon' => '<line x1="6" y1="20" x2="6" y2="13"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="18" y1="20" x2="18" y2="9"/><line x1="3" y1="20" x2="21" y2="20"/>'],
                    ['route' => 'admin.settings.edit', 'label' => 'Pengaturan QRIS & Rekening', 'sub' => null, 'icon' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>'],
                ];
            @endphp

            @foreach ($menus as $menu)
                @php
                    $active = request()->routeIs($menu['route']);
                    $href = $menu['route'] === 'admin.donations.index'
                        ? route($menu['route'], ['status' => 'pending'])
                        : route($menu['route']);
                @endphp
                <a href="{{ $href }}"
                    class="relative flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm transition {{ $active ? 'bg-emerald-50 font-bold text-emerald-700' : 'font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    @if ($active)
                        <span class="absolute left-0 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-emerald-600"></span>
                    @endif
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">{!! $menu['icon'] !!}</svg>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate">{{ $menu['label'] }}</span>
                        @if ($menu['sub'])
                            <span class="mt-0.5 block text-[11px] font-bold text-amber-600">{{ $menu['sub'] }}</span>
                        @endif
                    </span>
                    @if ($menu['route'] === 'admin.donations.index' && $pendingCount > 0)
                        <span
                            class="grid h-5 min-w-5 shrink-0 place-items-center rounded-full bg-amber-400 px-1.5 text-[10px] font-extrabold text-white">{{ $pendingCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="shrink-0 border-t border-slate-100 p-3">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
                class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                ↗ Pratinjau Landing Page
            </a>
        </div>
    </aside>

    <div id="admin-sidebar-overlay"
        class="fixed inset-0 z-40 hidden bg-slate-900/40 backdrop-blur-sm lg:hidden print:hidden"></div>

    {{-- Konten --}}
    <div class="flex min-h-screen flex-col lg:pl-64 print:pl-0">
        <header
            class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur-md print:hidden">
            <div class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-sidebar-toggle
                        class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 lg:hidden">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            viewBox="0 0 24 24">
                            <line x1="4" y1="6" x2="20" y2="6" />
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <line x1="4" y1="18" x2="20" y2="18" />
                        </svg>
                    </button>

                    <span
                        class="inline-flex min-w-0 items-center gap-2 truncate rounded-full border border-emerald-100 bg-emerald-50 px-3 py-2 text-[11px] font-bold text-emerald-700 sm:px-4 sm:text-xs">
                        <span class="shrink-0">🕐</span>
                        <span class="hidden truncate sm:inline">Subuh Hari Ini:
                            {{ $settings['subuh_time'] ?? '04:35' }} WIB • Countdown:</span>
                        <span class="sm:hidden">Subuh:</span>
                        <span class="tabular-nums" data-countdown-subuh="{{ $settings['subuh_time'] ?? '04:35' }}">--:--:--</span>
                    </span>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                    <a href="{{ route('admin.donations.index', ['status' => 'pending']) }}"
                        class="relative grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50"
                        title="Konfirmasi menunggu verifikasi">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                        @if ($pendingCount > 0)
                            <span
                                class="absolute -right-1 -top-1 grid h-4 min-w-4 place-items-center rounded-full bg-amber-400 px-1 text-[9px] font-extrabold text-white">{{ $pendingCount }}</span>
                        @endif
                    </a>

                    <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>

                    <div class="flex items-center gap-2.5">
                        <span
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-xs font-extrabold text-white">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden leading-tight sm:block">
                            <span class="block text-xs font-extrabold text-slate-800">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] font-medium text-slate-400">(Super Admin)</span>
                        </span>
                    </div>

                    <form action="{{ route('admin.logout') }}" method="POST" class="no-print">
                        @csrf
                        <button type="submit" title="Keluar"
                            class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="pointer-events-none fixed inset-x-0 top-4 z-50 flex justify-center px-4 print:hidden">
                <div data-toast
                    class="pointer-events-auto flex max-w-md items-start gap-3 rounded-2xl border border-emerald-200 bg-white px-4 py-3.5 shadow-xl">
                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-emerald-100 text-sm">✓</span>
                    <p class="text-sm font-semibold text-slate-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <main class="mx-auto w-full max-w-[1400px] flex-1 px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        <footer class="px-4 pb-6 text-center text-[11px] text-slate-400 print:hidden">
            © {{ date('Y') }} {{ $settings['program_name'] ?? 'Sedekah Subuh' }} · Dashboard Pengelola
        </footer>
    </div>

    @stack('scripts')
</body>

</html>
