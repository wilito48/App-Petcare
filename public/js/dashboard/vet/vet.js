/**
 * VET DASHBOARD CHARTS
 * Configuración de Chart.js para el dashboard del veterinario
 */

document.addEventListener('DOMContentLoaded', function () {
    initAppointmentsChart();
    initStatusChart();
    initSpeciesChart();
});

/**
 * Gráfico de Citas por Mes (Barras)
 */
function initAppointmentsChart() {
    const ctx = document.getElementById('appointmentsChart');
    if (!ctx) return;

    const chartData = JSON.parse(ctx.dataset.chartData || '{}');
    if (!chartData.labels || !chartData.data) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Citas',
                data: chartData.data,
                backgroundColor: 'rgba(78, 115, 223, 0.8)',
                borderColor: 'rgb(78, 115, 223)',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(78, 115, 223, 1)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 15,
                    titleFont: { size: 15, weight: 'bold' },
                    bodyFont: { size: 14 },
                    borderColor: 'rgba(78, 115, 223, 0.5)',
                    borderWidth: 2,
                    displayColors: false,
                    callbacks: {
                        label: function (context) {
                            return context.parsed.y + ' cita' + (context.parsed.y !== 1 ? 's' : '');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 },
                        color: '#858796'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)',
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 12, weight: '600' },
                        color: '#858796'
                    }
                }
            }
        }
    });
}

/**
 * Gráfico de Citas por Estado (Dona)
 */
function initStatusChart() {
    const ctx = document.getElementById('statusChart');
    if (!ctx) return;

    const chartData = JSON.parse(ctx.dataset.chartData || '{}');
    if (!chartData.labels || !chartData.data) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: chartData.labels,
            datasets: [{
                data: chartData.data,
                backgroundColor: [
                    'rgba(78, 115, 223, 0.9)',
                    'rgba(28, 200, 138, 0.9)',
                    'rgba(54, 185, 204, 0.9)',
                    'rgba(246, 194, 62, 0.9)',
                    'rgba(231, 74, 59, 0.9)',
                ],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: { size: 12, weight: '600' },
                        color: '#858796',
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    borderColor: 'rgba(78, 115, 223, 0.5)',
                    borderWidth: 2,
                    callbacks: {
                        label: function (context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
}

/**
 * Gráfico de Especies Atendidas (Barras Horizontales)
 */
function initSpeciesChart() {
    const ctx = document.getElementById('speciesChart');
    if (!ctx) return;

    const chartData = JSON.parse(ctx.dataset.chartData || '{}');
    if (!chartData.labels || !chartData.data) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Pacientes',
                data: chartData.data,
                backgroundColor: 'rgba(28, 200, 138, 0.8)',
                borderColor: 'rgb(28, 200, 138)',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(28, 200, 138, 1)',
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    borderColor: 'rgba(28, 200, 138, 0.5)',
                    borderWidth: 2,
                    displayColors: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 },
                        color: '#858796'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)',
                        drawBorder: false
                    }
                },
                y: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 12, weight: '600' },
                        color: '#858796'
                    }
                }
            }
        }
    });
}
