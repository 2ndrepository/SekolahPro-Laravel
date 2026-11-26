import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

const rupiah = (n) => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
const number = (n) => (Number(n) || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 });
window.fmtRupiah = rupiah;
window.fmtNumber = number;

/* ------------------------------------------------------------------ tema gelap/terang */
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try { localStorage.setItem('theme', this.dark ? 'dark' : 'light'); } catch (e) {}
        window.dispatchEvent(new CustomEvent('theme-changed'));
    },
});

/* ------------------------------------------------------------------ dialog konfirmasi (form[data-confirm]) */
Alpine.data('confirmDialog', () => ({
    open: false, title: '', message: '', button: 'Ya, lanjutkan', danger: true, form: null,
    init() {
        document.addEventListener('submit', (e) => {
            const f = e.target;
            if (f.dataset && f.dataset.confirm && !f.dataset.confirmed) {
                e.preventDefault();
                this.form = f;
                this.title = f.dataset.confirmTitle || 'Konfirmasi';
                this.message = f.dataset.confirm;
                this.button = f.dataset.confirmButton || 'Ya, lanjutkan';
                this.danger = f.dataset.confirmTone !== 'primary';
                this.open = true;
            }
        }, true);
    },
    accept() {
        this.open = false;
        this.form.dataset.confirmed = '1';
        this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit();
    },
}));

/* ------------------------------------------------------------------ toast */
Alpine.data('toasts', (initial = []) => ({
    items: [],
    init() { initial.forEach((t) => this.push(t.type, t.message)); },
    push(type, message) {
        const id = Date.now() + Math.random();
        this.items.push({ id, type, message });
        setTimeout(() => this.remove(id), type === 'error' ? 7000 : 4500);
    },
    remove(id) { this.items = this.items.filter((t) => t.id !== id); },
}));

/* ------------------------------------------------------------------ editor teks kaya */
Alpine.data('richEditor', (name) => ({
    init() {
        const area = this.$refs.area;
        area.innerHTML = this.form[name] || '';
        this.$watch('form.' + name, (v) => { if ((v || '') !== area.innerHTML) area.innerHTML = v || ''; });
    },
    sync() { this.form[name] = this.$refs.area.innerHTML; },
    cmd(c) { this.$refs.area.focus(); document.execCommand(c, false, null); this.sync(); },
    block(tag) { this.$refs.area.focus(); document.execCommand('formatBlock', false, tag); this.sync(); },
    link() {
        const url = window.prompt('Alamat tautan (https://...)');
        if (url) { this.$refs.area.focus(); document.execCommand('createLink', false, url); this.sync(); }
    },
}));

/* ------------------------------------------------------------------ grafik generik */
function chartTheme() {
    const dark = document.documentElement.classList.contains('dark');
    return { grid: dark ? 'rgba(255,255,255,.07)' : 'rgba(15,23,42,.06)', text: dark ? '#94a3b8' : '#64748b', card: dark ? '#0e1816' : '#ffffff' };
}
const PALETTE = ['#10b981', '#6366f1', '#f59e0b', '#ec4899', '#0ea5e9', '#8b5cf6', '#f97316', '#14b8a6'];

/** cfg: { type: 'line'|'bar'|'doughnut', labels: [], datasets: [{label, data, color}], money: bool, stacked: bool, horizontal: bool } */
Alpine.data('appChart', (cfg) => ({
    chart: null,
    init() {
        this.build();
        window.addEventListener('theme-changed', () => { this.chart?.destroy(); this.build(); });
    },
    build() {
        const t = chartTheme();
        const ctx = this.$refs.canvas.getContext('2d');
        const fmt = cfg.money ? rupiah : number;
        const grad = (c) => { const g = ctx.createLinearGradient(0, 0, 0, 300); g.addColorStop(0, c + '55'); g.addColorStop(1, c + '00'); return g; };
        const isDough = cfg.type === 'doughnut';
        const datasets = cfg.datasets.map((d, i) => {
            const color = d.color || PALETTE[i % PALETTE.length];
            if (isDough) return { data: d.data, backgroundColor: cfg.labels.map((_, j) => PALETTE[j % PALETTE.length]), borderColor: t.card, borderWidth: 3, hoverOffset: 6 };
            if (cfg.type === 'line') return { label: d.label, data: d.data, borderColor: color, backgroundColor: grad(color), fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 };
            return { label: d.label, data: d.data, backgroundColor: color, borderRadius: 6, maxBarThickness: 36 };
        });
        this.chart = new Chart(ctx, {
            type: cfg.type,
            data: { labels: cfg.labels, datasets },
            options: {
                responsive: true, maintainAspectRatio: false, indexAxis: cfg.horizontal ? 'y' : 'x',
                interaction: { mode: 'index', intersect: false }, cutout: isDough ? '66%' : undefined,
                plugins: {
                    legend: { display: isDough ? false : cfg.datasets.length > 1, position: 'top', align: 'end', labels: { color: t.text, usePointStyle: true, pointStyle: 'circle', boxWidth: 8, boxHeight: 8, padding: 16, font: { size: 12 } } },
                    tooltip: { backgroundColor: '#0f172a', padding: 10, cornerRadius: 10, callbacks: { label: (c) => ' ' + (c.dataset.label ? c.dataset.label + ': ' : c.label + ': ') + fmt(isDough ? c.parsed : (cfg.horizontal ? c.parsed.x : c.parsed.y)) } },
                },
                scales: isDough ? {} : {
                    x: { stacked: !!cfg.stacked, grid: { display: !!cfg.horizontal, color: t.grid }, ticks: { color: t.text, maxRotation: 0, autoSkip: true, maxTicksLimit: 8 }, border: { display: false }, beginAtZero: true },
                    y: { stacked: !!cfg.stacked, beginAtZero: true, grid: { display: !cfg.horizontal, color: t.grid }, ticks: { color: t.text, precision: 0, callback: cfg.money && !cfg.horizontal ? (v) => (v >= 1e6 ? v / 1e6 + ' jt' : v) : undefined }, border: { display: false } },
                },
            },
        });
    },
}));

/* ------------------------------------------------------------------ situs publik */
Alpine.data('carousel', (count, interval = 6000) => ({
    i: 0, timer: null,
    init() { this.play(); },
    play() { clearInterval(this.timer); if (count > 1) this.timer = setInterval(() => this.next(), interval); },
    next() { this.i = (this.i + 1) % count; },
    prev() { this.i = (this.i - 1 + count) % count; },
    go(n) { this.i = n; this.play(); },
}));

Alpine.data('lightbox', (items) => ({
    open: false, i: 0, items,
    show(n) { this.i = n; this.open = true; document.body.classList.add('overflow-hidden'); },
    close() { this.open = false; document.body.classList.remove('overflow-hidden'); },
    next() { this.i = (this.i + 1) % this.items.length; },
    prev() { this.i = (this.i - 1 + this.items.length) % this.items.length; },
}));

Alpine.data('countUp', (target) => ({
    val: 0,
    init() {
        const io = new IntersectionObserver((entries) => {
            if (!entries[0].isIntersecting) return;
            io.disconnect();
            const start = performance.now(); const dur = 1200;
            const tick = (now) => {
                const p = Math.min(1, (now - start) / dur);
                this.val = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
        io.observe(this.$el);
    },
}));

/* tombol "salin" sederhana */
window.copyText = async (text, btn) => {
    try { await navigator.clipboard.writeText(text); if (btn) { const o = btn.textContent; btn.textContent = 'Tersalin!'; setTimeout(() => (btn.textContent = o), 1500); } } catch (e) {}
};

Alpine.start();
