import './bootstrap';

window.formatRupiah = function (value) {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
};

function initCountdownSubuh() {
    const el = document.querySelector('[data-countdown-subuh]');
    if (!el) return;

    const [sh, sm] = (el.dataset.countdownSubuh || '04:35').split(':').map(Number);

    const tick = () => {
        const now = new Date();
        const target = new Date(now);
        target.setHours(sh, sm, 0, 0);
        if (target <= now) target.setDate(target.getDate() + 1);
        const diff = Math.floor((target - now) / 1000);
        const h = String(Math.floor(diff / 3600)).padStart(2, '0');
        const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
        const s = String(diff % 60).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
    };

    tick();
    setInterval(tick, 1000);
}

document.addEventListener('DOMContentLoaded', () => {
    initCountdownSubuh();

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        setTimeout(() => {
            toast.style.transition = 'opacity .4s ease, transform .4s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-8px)';
            setTimeout(() => toast.remove(), 400);
        }, 5000);
    });

    document.querySelectorAll('[data-count]').forEach((el) => {
        const target = Number(el.dataset.count || 0);
        const duration = 900;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = window.formatRupiah(Math.round(target * eased));

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        el.textContent = window.formatRupiah(0);
        requestAnimationFrame(step);
    });

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy]');
        if (!button) return;

        const text = button.dataset.copy;
        const original = button.innerHTML;

        try {
            await navigator.clipboard.writeText(text);
        } catch (error) {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            temp.remove();
        }

        button.innerHTML = 'Tersalin ✓';
        button.classList.add('border-emerald-300', 'text-emerald-700', 'bg-emerald-50');

        setTimeout(() => {
            button.innerHTML = original;
            button.classList.remove('border-emerald-300', 'text-emerald-700', 'bg-emerald-50');
        }, 1800);
    });
});
