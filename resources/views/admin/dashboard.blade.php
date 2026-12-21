@extends('layouts.admin')

@section('title', 'Ringkasan Utama')

@section('content')
    {{-- 4 Kartu Ringkasan --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Total Dana Masuk --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 p-5 text-white shadow-lg shadow-emerald-600/20">
            <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -bottom-8 -left-4 h-20 w-20 rounded-full bg-white/5"></div>

            <div class="relative flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-emerald-50 sm:text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 3v12" />
                    <path d="m7 10 5 5 5-5" />
                    <path d="M5 21h14" />
                </svg>
                Total Dana Masuk
            </div>
            <p class="relative mt-3 text-2xl font-extrabold tabular-nums sm:text-[28px]">
                {{ \App\Support\Money::format($totalIn) }}</p>

            <div class="relative mt-3 h-1.5 overflow-hidden rounded-full bg-white/25">
                <div class="h-full rounded-full bg-white/90" style="width: {{ $pctVerified }}%"></div>
            </div>
            <p class="relative mt-2 text-[11px] font-semibold text-emerald-50/90">
                {{ $growth !== null ? ($growth >= 0 ? '+' : '') . number_format($growth, 1, ',', '.') . '% vs minggu lalu' : 'Belum ada pembanding' }}
                • {{ number_format($donaturCount) }} donatur
            </p>
        </div>

        {{-- Total Disalurkan --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-500 sm:text-sm">
                <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" />
                </svg>
                Total Disalurkan
            </div>
            <p class="mt-3 text-2xl font-extrabold tabular-nums text-slate-900 sm:text-[28px]">
                {{ \App\Support\Money::format($totalOut) }}</p>

            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-emerald-500" style="width: {{ $pctDisbursed }}%"></div>
            </div>
            <p class="mt-2 text-[11px] font-semibold text-slate-400">
                {{ number_format($pctDisbursed, 1, ',', '.') }}% tersalurkan • {{ $programCount }} program
            </p>
        </div>

        {{-- Sisa Saldo Kas --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 p-5 text-white shadow-lg shadow-emerald-600/20">
            <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>

            <div class="relative flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-emerald-50 sm:text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <rect x="3" y="6" width="18" height="13" rx="2" />
                    <path d="M3 10h18" />
                    <path d="M7 15h4" />
                </svg>
                Sisa Saldo Kas
            </div>
            <p class="relative mt-3 text-2xl font-extrabold tabular-nums sm:text-[28px]">
                {{ \App\Support\Money::format($balance) }}</p>

            <div class="relative mt-3 h-1.5 overflow-hidden rounded-full bg-white/25">
                <div class="h-full rounded-full bg-white/90" style="width: {{ $pctBalance }}%"></div>
            </div>
            <p class="relative mt-2 text-[11px] font-semibold text-emerald-50/90">
                {{ number_format($pctBalance, 1, ',', '.') }}% dari total dana masuk • Siap disalurkan
            </p>
        </div>

        {{-- Verifikasi Pending --}}
        <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-500 sm:text-sm">
                <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                Verifikasi Pending
            </div>
            <p class="mt-3 text-2xl font-extrabold tabular-nums text-slate-900 sm:text-[28px]">
                {{ $pendingCount }} Donasi</p>
            <p class="mt-1 text-[11px] font-semibold text-slate-400">Menunggu konfirmasi Anda</p>

            <a href="{{ route('admin.donations.index', ['status' => 'pending']) }}"
                class="mt-auto inline-flex w-fit items-center gap-1.5 rounded-lg bg-amber-400 px-3.5 py-2 text-xs font-extrabold text-white shadow-md shadow-amber-400/25 transition hover:bg-amber-500">
                Cek Sekarang →
            </a>
        </div>
    </div>

    {{-- Aktivitas & Penyaluran --}}
    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 p-4 sm:p-5">
                <h2 class="text-sm font-extrabold text-slate-800 sm:text-base">Aktivitas Donasi Terbaru &amp;
                    Verifikasi</h2>
                <a href="{{ route('admin.donations.index', ['status' => 'all']) }}"
                    class="text-xs font-bold text-emerald-600 transition hover:text-emerald-700 hover:underline">Lihat
                    semua →</a>
            </div>

            @if ($activity->isEmpty())
                <p class="p-8 text-center text-sm text-slate-500">Belum ada aktivitas donasi.</p>
            @else
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="px-5 py-3">Donatur</th>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3 text-right">Nominal</th>
                                <th class="px-5 py-3">Metode</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Doa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($activity as $donation)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <span class="font-bold text-slate-800">{{ $donation->displayName() }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-slate-500">
                                        {{ $donation->timeLabel() }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right font-extrabold tabular-nums text-slate-900">
                                        {{ \App\Support\Money::format($donation->amount) }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <span
                                            class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-bold text-slate-600">{{ $donation->methodLabel() }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        @if ($donation->status === 'approved')
                                            <span
                                                class="rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-extrabold text-emerald-700">Berhasil</span>
                                        @elseif ($donation->status === 'pending')
                                            <a href="{{ route('admin.donations.index', ['status' => 'pending']) }}"
                                                class="block rounded-lg bg-amber-50 px-2.5 py-1.5 text-[11px] font-bold leading-tight text-amber-700 transition hover:bg-amber-100">
                                                Menunggu Verifikasi<br>
                                                <span class="text-[10px] underline">[Verifikasi Sekarang]</span>
                                            </a>
                                        @else
                                            <span
                                                class="rounded-full bg-rose-100 px-2.5 py-1 text-[11px] font-extrabold text-rose-600">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="max-w-[200px] px-5 py-3.5 text-xs text-slate-500">
                                        <span class="block truncate"
                                            title="{{ $donation->prayer }}">{{ $donation->prayer ?: '—' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <ul class="divide-y divide-slate-100 md:hidden">
                    @foreach ($activity as $donation)
                        <li class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-slate-800">
                                        {{ $donation->displayName() }}</p>
                                    <p class="mt-0.5 text-[11px] font-medium text-slate-400">
                                        {{ $donation->timeLabel() }} ·
                                        {{ $donation->methodLabel() }}</p>
                                </div>
                                <span class="shrink-0 text-sm font-extrabold tabular-nums text-slate-900">
                                    {{ \App\Support\Money::format($donation->amount) }}</span>
                            </div>
                            <div class="mt-2 flex items-center justify-between gap-2">
                                @if ($donation->status === 'approved')
                                    <span
                                        class="rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-extrabold text-emerald-700">Berhasil</span>
                                @elseif ($donation->status === 'pending')
                                    <a href="{{ route('admin.donations.index', ['status' => 'pending']) }}"
                                        class="rounded-lg bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700">Menunggu
                                        Verifikasi →</a>
                                @else
                                    <span
                                        class="rounded-full bg-rose-100 px-2.5 py-1 text-[11px] font-extrabold text-rose-600">Ditolak</span>
                                @endif
                                @if ($donation->prayer)
                                    <span class="truncate text-[11px] italic text-slate-400"
                                        title="{{ $donation->prayer }}">{{ $donation->prayer }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="border-t border-slate-100 p-4 text-center">
                <a href="{{ route('admin.donations.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                    ＋ Catat Donasi Manual
                </a>
            </div>
        </div>

        <div class="flex flex-col rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <h2 class="text-sm font-extrabold text-slate-800 sm:text-base">Penyaluran Terakhir (Arus Keluar)</h2>
            </div>

            <div class="flex-1 p-4 sm:p-5">
                @if ($recentDisbursements->isEmpty())
                    <p class="py-8 text-center text-sm text-slate-500">Belum ada penyaluran tercatat.</p>
                @else
                    <ol class="relative ml-2 space-y-5 border-l-2 border-slate-100 pl-5">
                        @foreach ($recentDisbursements as $index => $item)
                            <li class="relative">
                                <span
                                    class="absolute -left-[27px] top-1.5 h-3 w-3 rounded-full ring-4 ring-white {{ $index % 2 === 0 ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>

                                <div class="flex items-start gap-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-extrabold leading-snug text-slate-800">
                                            {{ $item->description }}</p>
                                        <p class="mt-1 text-base font-extrabold tabular-nums text-emerald-600">
                                            {{ \App\Support\Money::format($item->amount) }}</p>
                                        <p class="mt-1 flex items-center gap-1 text-[11px] font-medium text-slate-400">
                                            🕐
                                            @if ($item->disbursed_at->isToday())
                                                                    Hari ini, {{ $item->created_at->format('H:i') }}
                                            @elseif ($item->disbursed_at->isYesterday())
                                                                    Kemarin, {{ $item->created_at->format('H:i') }}
                                            @else
                                                {{ $item->disbursed_at->translatedFormat('d M Y') }}
                                            @endif
                                        </p>
                                    </div>

                                    @if ($item->photo_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                            target="_blank" rel="noopener" class="shrink-0">
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) }}"
                                                alt="Dokumentasi"
                                                class="h-16 w-16 rounded-xl border border-slate-100 object-cover shadow-sm">
                                        </a>
                                    @else
                                        <span
                                            class="grid h-16 w-16 shrink-0 place-items-center rounded-xl bg-slate-50 text-xl">🏠</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="border-t border-slate-100 p-4 text-center">
                <a href="{{ route('admin.disbursements.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                    ＋ Catat Penyaluran Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Chart Arus Dana --}}
    <div class="mt-5">
        @include('admin.partials.chart-panel', ['chart' => $chart, 'recap' => $recap])
    </div>
@endsection
