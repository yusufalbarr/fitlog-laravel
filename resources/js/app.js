import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
Alpine.start();

window.Chart = Chart;

/**
 * Grafik berat badan.
 * Pakai: <canvas data-weight-chart data-chart='{"labels":[...],"data":[...]}'></canvas>
 */
document.querySelectorAll('canvas[data-weight-chart]').forEach((canvas) => {
    let payload;

    try {
        payload = JSON.parse(canvas.dataset.chart);
    } catch (e) {
        return;
    }

    const height = canvas.parentElement ? canvas.parentElement.clientHeight : 260;
    const gradient = canvas.getContext('2d').createLinearGradient(0, 0, 0, height || 260);
    gradient.addColorStop(0, 'rgba(52, 211, 153, 0.35)');
    gradient.addColorStop(1, 'rgba(52, 211, 153, 0)');

    const axis = {
        ticks: { color: '#71717a' },
        grid: { color: 'rgba(255, 255, 255, 0.05)' },
        border: { display: false },
    };

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: payload.labels,
            datasets: [
                {
                    label: 'Berat (kg)',
                    data: payload.data,
                    borderColor: '#34d399',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#34d399',
                    pointBorderColor: '#09090b',
                    pointBorderWidth: 2,
                },
            ],
        },
        options: {
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#18181b',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    titleColor: '#fafafa',
                    bodyColor: '#a1a1aa',
                    padding: 10,
                    displayColors: false,
                },
            },
            scales: { x: axis, y: axis },
        },
    });
});
