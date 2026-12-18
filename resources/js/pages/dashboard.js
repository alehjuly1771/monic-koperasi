import {
    Chart,
    BarController,
    BarElement,
    LineController,
    LineElement,
    PointElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend,
} from 'chart.js';
import { getJson } from '../modules/http.js';
import { formatRupiah } from '../modules/format.js';

Chart.register(BarController, BarElement, LineController, LineElement, PointElement, CategoryScale, LinearScale, Tooltip, Legend);

export default async function initDashboard() {
    const canvas = document.getElementById('grafikKeuangan');

    if (!canvas) {
        return;
    }

    const status = document.getElementById('grafikStatus');

    try {
        const data = await getJson(canvas.dataset.url);
        status.remove();
        renderChart(canvas, data);
    } catch (error) {
        status.textContent = `Grafik gagal dimuat: ${error.message}`;
    }
}

function renderChart(canvas, data) {
    const styles = getComputedStyle(document.documentElement);
    const color = (name) => styles.getPropertyValue(name).trim();

    Chart.defaults.font.family = styles.getPropertyValue('--bs-body-font-family');
    Chart.defaults.color = color('--nm-text-muted');

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: data.label,
            datasets: [
                { label: 'Setoran simpanan', data: data.setoran, backgroundColor: color('--nm-success'), borderRadius: 4, maxBarThickness: 28 },
                { label: 'Penarikan simpanan', data: data.penarikan, backgroundColor: color('--nm-warning'), borderRadius: 4, maxBarThickness: 28 },
                { label: 'Pencairan pinjaman', data: data.pencairan, backgroundColor: color('--nm-primary'), borderRadius: 4, maxBarThickness: 28 },
                {
                    type: 'line',
                    label: 'Angsuran diterima',
                    data: data.angsuran,
                    borderColor: color('--nm-text'),
                    backgroundColor: color('--nm-text'),
                    tension: 0.35,
                    pointRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                tooltip: {
                    callbacks: { label: (ctx) => `${ctx.dataset.label}: ${formatRupiah(ctx.parsed.y)}` },
                },
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(120, 134, 154, 0.18)' },
                    ticks: {
                        callback: (value) => (value >= 1e6 ? `${value / 1e6} jt` : value >= 1e3 ? `${value / 1e3} rb` : value),
                    },
                },
            },
        },
    });
}
