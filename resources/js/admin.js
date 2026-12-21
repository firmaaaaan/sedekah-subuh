import Chart from 'chart.js/auto';

function initSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-sidebar-overlay');
    const toggles = document.querySelectorAll('[data-sidebar-toggle]');

    if (!sidebar || !toggles.length) return;

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        if (overlay) overlay.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    toggles.forEach((btn) => btn.addEventListener('click', () => setOpen(sidebar.classList.contains('-translate-x-full'))));
    if (overlay) overlay.addEventListener('click', () => setOpen(false));

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            sidebar.classList.remove('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        } else if (!overlay?.classList.contains('hidden')) {
            setOpen(false);
        }
    });

    if (window.innerWidth >= 1024) {
        sidebar.classList.remove('-translate-x-full');
    }
}

function formatShort(value) {
    const n = Number(value) || 0;
    if (Math.abs(n) >= 1_000_000) return `${(n / 1_000_000).toLocaleString('id-ID')} jt`;
    if (Math.abs(n) >= 1_000) return `${(n / 1_000).toLocaleString('id-ID')} rb`;
    return n.toLocaleString('id-ID');
}

function initChart() {
    const canvas = document.getElementById('arus-chart');
    const periods = window.adminChart;

    if (!canvas || !periods) return;

    const titles = {
        today: 'Arus Dana Masuk vs Penyaluran (Hari Ini)',
        '7': 'Arus Dana Masuk vs Penyaluran (7 Hari Terakhir)',
        '30': 'Arus Dana Masuk vs Penyaluran (30 Hari Terakhir)',
    };

    const buildDatasets = (data) => [
        {
            type: 'bar',
            label: 'Dana Masuk',
            data: data.masuk,
            backgroundColor: '#059669',
            hoverBackgroundColor: '#047857',
            borderRadius: 6,
            maxBarThickness: 30,
            order: 3,
        },
        {
            type: 'line',
            label: 'Dana Keluar',
            data: data.keluar,
            borderColor: '#14b8a6',
            backgroundColor: '#14b8a6',
            borderWidth: 2.5,
            tension: 0.4,
            pointRadius: 3,
            pointHoverRadius: 5,
            order: 2,
        },
        {
            type: 'line',
            label: 'Saldo Kumulatif',
            data: data.saldo,
            borderColor: '#f59e0b',
            backgroundColor: '#f59e0b',
            borderWidth: 2.5,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 5,
            order: 1,
        },
    ];

    const defaultPeriod = periods['7'] ? '7' : Object.keys(periods)[0];

    const chart = new Chart(canvas, {
        type: 'bar',
        data: {
            labels: periods[defaultPeriod].labels,
            datasets: buildDatasets(periods[defaultPeriod]),
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        color: '#475569',
                        font: { size: 11, weight: '600' },
                    },
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.dataset.label}: Rp ${(Number(ctx.parsed.y) || 0).toLocaleString('id-ID')}`,
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 10 }, maxRotation: 0, autoSkip: true, maxTicksLimit: 15 },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    border: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 10 }, callback: (value) => formatShort(value) },
                },
            },
        },
    });

    const titleEl = document.querySelector('[data-chart-title]');
    if (titleEl && titles[defaultPeriod]) titleEl.textContent = titles[defaultPeriod];

    document.querySelectorAll('[data-chart-period]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const period = btn.dataset.chartPeriod;
            if (!periods[period]) return;

            document.querySelectorAll('[data-chart-period]').forEach((b) => {
                b.classList.remove('bg-white', 'text-slate-900', 'shadow-sm', 'font-bold');
                b.classList.add('text-slate-500', 'font-semibold');
            });
            btn.classList.add('bg-white', 'text-slate-900', 'shadow-sm', 'font-bold');
            btn.classList.remove('text-slate-500', 'font-semibold');

            chart.data.labels = periods[period].labels;
            chart.data.datasets = buildDatasets(periods[period]);
            chart.update();

            if (titleEl && titles[period]) titleEl.textContent = titles[period];
        });
    });
}

function initExport() {
    const recap = window.adminRecap;

    document.querySelectorAll('[data-export="csv"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!Array.isArray(recap) || !recap.length) return;

            const escape = (value) => `"${String(value).replace(/"/g, '""')}"`;
            const lines = [
                ['Tanggal', 'Dana Masuk', 'Dana Keluar', 'Saldo Akhir'].map(escape).join(';'),
                ...recap.map((row) => [row.label, row.masuk, row.keluar, row.saldo].map(escape).join(';')),
            ];

            const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `laporan-arus-dana-${new Date().toISOString().slice(0, 10)}.csv`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        });
    });

    document.querySelectorAll('[data-print]').forEach((btn) => {
        btn.addEventListener('click', () => window.print());
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initChart();
    initExport();
});
