<div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div
        class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <h2 data-chart-title
            class="text-sm font-extrabold text-slate-800 sm:text-base">
            Arus Dana Masuk vs Penyaluran (7 Hari Terakhir)</h2>

        <div class="flex flex-wrap items-center gap-2 no-print">
            <div class="flex rounded-lg bg-slate-100 p-1 text-xs">
                <button type="button" data-chart-period="today"
                    class="rounded-md px-3 py-1.5 font-semibold text-slate-500 transition">Hari Ini</button>
                <button type="button" data-chart-period="7"
                    class="rounded-md px-3 py-1.5 font-bold text-slate-900 shadow-sm bg-white transition">7 Hari</button>
                <button type="button" data-chart-period="30"
                    class="rounded-md px-3 py-1.5 font-semibold text-slate-500 transition">30 Hari</button>
            </div>
            <button type="button" data-print
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50">
                ⬇ Export PDF
            </button>
            <button type="button" data-export="csv"
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50">
                ⬇ Export Excel
            </button>
        </div>
    </div>

    <div class="h-72 p-3 sm:h-80 sm:p-4">
        <canvas id="arus-chart"></canvas>
    </div>
</div>

<script>
    window.adminChart = @json($chart);
    window.adminRecap = @json($recap);
</script>
