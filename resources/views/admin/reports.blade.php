@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-slate-900 sm:text-2xl">Laporan Keuangan</h1>
        <p class="mt-1 text-sm text-slate-500">Rekap arus dana masuk &amp; penyaluran 30 hari terakhir.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Masuk Hari Ini</span>
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-100 text-sm">💰</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tabular-nums text-emerald-600">
                {{ \App\Support\Money::format($todayIn) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-slate-400">
                Keluar hari ini {{ \App\Support\Money::format($todayOut) }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Masuk 7 Hari</span>
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-teal-100 text-sm">📈</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tabular-nums text-teal-600">
                {{ \App\Support\Money::format($weekIn) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-slate-400">
                Keluar 7 hari {{ \App\Support\Money::format($weekOut) }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Total Dana Masuk</span>
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-sky-100 text-sm">🏦</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tabular-nums text-slate-900">
                {{ \App\Support\Money::format($totalIn) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-slate-400">Akumulasi seluruh donasi terverifikasi</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Sisa Saldo Kas</span>
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-amber-100 text-sm">🤲</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tabular-nums text-slate-900">
                {{ \App\Support\Money::format($balance) }}</p>
            <p class="mt-1 text-[11px] font-semibold text-slate-400">
                Total disalurkan {{ \App\Support\Money::format($totalOut) }}</p>
        </div>
    </div>

    <div class="mt-5">
        @include('admin.partials.chart-panel', ['chart' => $chart, 'recap' => array_reverse($recap)])
    </div>

    <div class="mt-5 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 p-4 sm:p-5">
            <h2 class="text-sm font-extrabold text-slate-800 sm:text-base">Rekap Harian (30 Hari Terakhir)</h2>
            <span class="text-xs font-semibold text-slate-400">Diurutkan dari terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3 text-right">Dana Masuk</th>
                        <th class="px-5 py-3 text-right">Dana Keluar</th>
                        <th class="px-5 py-3 text-right">Saldo Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recap as $row)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-slate-700">
                                {{ $row['label'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-bold tabular-nums {{ $row['masuk'] > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
                                {{ $row['masuk'] > 0 ? \App\Support\Money::format($row['masuk']) : '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-bold tabular-nums {{ $row['keluar'] > 0 ? 'text-rose-500' : 'text-slate-300' }}">
                                {{ $row['keluar'] > 0 ? \App\Support\Money::format($row['keluar']) : '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-extrabold tabular-nums text-slate-800">
                                {{ \App\Support\Money::format($row['saldo']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200 bg-slate-50 text-xs font-extrabold">
                        <td class="px-5 py-3 text-slate-600">TOTAL 30 HARI</td>
                        <td class="px-5 py-3 text-right tabular-nums text-emerald-600">
                            {{ \App\Support\Money::format(array_sum(array_column($recap, 'masuk'))) }}</td>
                        <td class="px-5 py-3 text-right tabular-nums text-rose-500">
                            {{ \App\Support\Money::format(array_sum(array_column($recap, 'keluar'))) }}</td>
                        <td class="px-5 py-3 text-right tabular-nums text-slate-800">
                            {{ \App\Support\Money::format($recap[0]['saldo'] ?? 0) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
