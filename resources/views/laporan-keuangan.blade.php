@extends('layouts.app')

@section('title', 'Laporan Keuangan — ' . $settings['program_name'])

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {{-- Toolbar --}}
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:border-emerald-300 hover:text-emerald-700">
                ← Kembali ke Beranda
            </a>
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-md shadow-emerald-600/25 transition hover:bg-emerald-700">
                ⬇ Cetak / Simpan sebagai PDF
            </button>
        </div>

        {{-- Kop Laporan --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:p-8">
            <div class="flex items-center justify-center gap-2.5">
                <span
                    class="grid h-10 w-10 place-items-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-base shadow-md shadow-emerald-600/25">🌿</span>
                <span class="text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">
                    {{ $settings['program_name'] }}</span>
            </div>
            <p class="mt-1 text-xs font-semibold text-slate-400">
                {{ $settings['address'] }} · Terdaftar: {{ $settings['license'] }}</p>

            <h1 class="mt-5 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                Laporan Keuangan &amp; Transparansi Donasi</h1>
            <p class="mt-1.5 text-xs font-semibold text-slate-500 sm:text-sm">
                Periode rekapitulasi: 30 hari terakhir · Dicetak:
                {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        {{-- Ringkasan --}}
        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Dana Masuk</p>
                <p class="mt-2 text-xl font-extrabold tabular-nums text-emerald-600 sm:text-2xl">
                    {{ \App\Support\Money::format($totalIn) }}</p>
                <p class="mt-1 text-[11px] font-semibold text-slate-400">
                    {{ number_format($donaturCount) }} donatur terverifikasi</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Total Disalurkan</p>
                <p class="mt-2 text-xl font-extrabold tabular-nums text-rose-500 sm:text-2xl">
                    {{ \App\Support\Money::format($totalOut) }}</p>
                <p class="mt-1 text-[11px] font-semibold text-slate-400">
                    {{ number_format($programCount) }} program penyaluran</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Sisa Saldo Kas</p>
                <p class="mt-2 text-xl font-extrabold tabular-nums text-slate-900 sm:text-2xl">
                    {{ \App\Support\Money::format($balance) }}</p>
                <p class="mt-1 text-[11px] font-semibold text-slate-400">Masuk − Keluar</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Donasi (30 Hari)</p>
                <p class="mt-2 text-xl font-extrabold tabular-nums text-slate-900 sm:text-2xl">
                    {{ number_format($donations->count()) }} transaksi</p>
                <p class="mt-1 text-[11px] font-semibold text-slate-400">Menampilkan 30 terbaru</p>
            </div>
        </div>

        {{-- Rekap Harian --}}
        <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-extrabold text-slate-800 sm:text-base">Rekap Harian Arus Dana
                    <span class="font-semibold text-slate-400">(30 hari)</span></h2>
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
                            <tr>
                                <td class="whitespace-nowrap px-5 py-2.5 font-semibold text-slate-700">
                                    {{ $row['label'] }}</td>
                                <td
                                    class="whitespace-nowrap px-5 py-2.5 text-right font-bold tabular-nums {{ $row['masuk'] > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
                                    {{ $row['masuk'] > 0 ? \App\Support\Money::format($row['masuk']) : '—' }}</td>
                                <td
                                    class="whitespace-nowrap px-5 py-2.5 text-right font-bold tabular-nums {{ $row['keluar'] > 0 ? 'text-rose-500' : 'text-slate-300' }}">
                                    {{ $row['keluar'] > 0 ? \App\Support\Money::format($row['keluar']) : '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-2.5 text-right font-extrabold tabular-nums text-slate-800">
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
                                {{ \App\Support\Money::format($balance) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            {{-- Donasi Terbaru --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-extrabold text-slate-800">Donasi Masuk Terbaru</h2>
                </div>

                @if ($donations->isEmpty())
                    <p class="p-8 text-center text-sm text-slate-500">Belum ada donasi terverifikasi.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr
                                    class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="px-5 py-3">Tanggal</th>
                                    <th class="px-5 py-3">Donatur</th>
                                    <th class="px-5 py-3">Metode</th>
                                    <th class="px-5 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($donations as $donation)
                                    <tr>
                                        <td class="whitespace-nowrap px-5 py-2.5 text-xs font-semibold text-slate-500">
                                            {{ $donation->donated_at->translatedFormat('d M Y') }}</td>
                                        <td class="px-5 py-2.5 font-semibold text-slate-800">
                                            {{ $donation->displayName() }}</td>
                                        <td class="whitespace-nowrap px-5 py-2.5 text-xs font-bold text-slate-500">
                                            {{ $donation->methodLabel() }}</td>
                                        <td class="whitespace-nowrap px-5 py-2.5 text-right font-bold tabular-nums text-emerald-600">
                                            {{ \App\Support\Money::format($donation->amount) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Penyaluran Terbaru --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-extrabold text-slate-800">Penyaluran Terbaru</h2>
                </div>

                @if ($disbursements->isEmpty())
                    <p class="p-8 text-center text-sm text-slate-500">Belum ada penyaluran tercatat.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr
                                    class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="px-5 py-3">Tanggal</th>
                                    <th class="px-5 py-3">Keterangan</th>
                                    <th class="px-5 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($disbursements as $item)
                                    <tr>
                                        <td class="whitespace-nowrap px-5 py-2.5 text-xs font-semibold text-slate-500">
                                            {{ $item->disbursed_at->translatedFormat('d M Y') }}</td>
                                        <td class="px-5 py-2.5 font-semibold text-slate-800">
                                            {{ $item->description }}</td>
                                        <td class="whitespace-nowrap px-5 py-2.5 text-right font-bold tabular-nums text-rose-500">
                                            {{ \App\Support\Money::format($item->amount) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <p class="mt-6 text-center text-[11px] leading-relaxed text-slate-400">
            Laporan ini dibuat otomatis dari sistem {{ $settings['program_name'] }}. Saldo akhir =
            Total Masuk − Total Disalurkan.<br>
            "{{ $settings['motto'] }}"
        </p>
    </div>
@endsection
