// Admin Dashboard - Charts
(function () {
    'use strict';

    // Verificar que Chart.js esté cargado
    if (typeof Chart === 'undefined') {
        console.error('Chart.js no está cargado');
        return;
    }

    // === CONFIGURACIÓN GLOBAL ===
    Chart.defaults.font.family = "'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
    Chart.defaults.color = '#858796';

    // Paleta de colores consistente
    const colors = {
        primary: '#4e73df',
        success: '#1cc88a',
        info: '#36b9cc',
        warning: '#f6c23e',
        danger: '#e74a3b',
        secondary: '#858796',
        purple: '#6f42c1',
        pink: '#e83e8c'
    };

    // === OBTENER ELEMENTOS ===
    const salesChartEl = document.getElementById('salesChart');
    const speciesChartEl = document.getElementById('speciesChart');
    const appointmentsChartEl = document.getElementById('appointmentsChart');
    const registrosChartEl = document.getElementById('registrosChart');

    // === GRÁFICO 1: VENTAS POR MES (Line Chart) ===
    if (salesChartEl) {
        const salesLabels = JSON.parse(salesChartEl.dataset.labels || '[]');
        const salesData = JSON.parse(salesChartEl.dataset.data || '[]');

        new Chart(salesChartEl, {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Ventas (S/.)',
                    data: salesData,
                    fill: true,
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: colors.primary,
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: colors.primary,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { padding: 15, usePointStyle: true }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12,
                        titleFont: { size: 13 },
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: (context) => 'S/ ' + context.parsed.y.toFixed(2)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => 'S/ ' + value.toFixed(0)
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // === GRÁFICO 2: CITAS POR ESTADO (Bar Chart) ===
    if (appointmentsChartEl) {
        const appointmentsLabels = JSON.parse(appointmentsChartEl.dataset.labels || '[]');
        const appointmentsData = JSON.parse(appointmentsChartEl.dataset.data || '[]');

        // Colores según estado
        const backgroundColors = appointmentsLabels.map(estado => {
            if (estado.includes('PENDIENTE')) return colors.warning;
            if (estado.includes('CONFIRMADA')) return colors.info;
            if (estado.includes('COMPLETADA')) return colors.success;
            if (estado.includes('CANCELADA')) return colors.secondary;
            if (estado.includes('NO_SHOW')) return colors.danger;
            return colors.secondary;
        });

        new Chart(appointmentsChartEl, {
            type: 'bar',
            data: {
                labels: appointmentsLabels.map(l => l.replace(/_/g, ' ')),
                datasets: [{
                    label: 'Cantidad',
                    data: appointmentsData,
                    backgroundColor: backgroundColors,
                    borderWidth: 0,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // === GRÁFICO 3: DISTRIBUCIÓN POR ESPECIE (Doughnut) ===
    if (speciesChartEl) {
        const speciesLabels = JSON.parse(speciesChartEl.dataset.labels || '[]');
        const speciesData = JSON.parse(speciesChartEl.dataset.data || '[]');

        new Chart(speciesChartEl, {
            type: 'doughnut',
            data: {
                labels: speciesLabels,
                datasets: [{
                    data: speciesData,
                    backgroundColor: [
                        colors.primary,
                        colors.success,
                        colors.info,
                        colors.warning,
                        colors.danger,
                        colors.purple,
                        colors.pink,
                        colors.secondary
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
                        position: 'right',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12
                    }
                }
            }
        });
    }

    // === GRÁFICO 4: REGISTROS MENSUALES (Multi-Line Chart) ===
    if (registrosChartEl) {
        const registrosLabels = JSON.parse(registrosChartEl.dataset.labels || '[]');
        const mascotasData = JSON.parse(registrosChartEl.dataset.mascotas || '[]');
        const ownersData = JSON.parse(registrosChartEl.dataset.owners || '[]');

        new Chart(registrosChartEl, {
            type: 'line',
            data: {
                labels: registrosLabels,
                datasets: [
                    {
                        label: 'Mascotas',
                        data: mascotasData,
                        borderColor: colors.success,
                        backgroundColor: 'rgba(28, 200, 138, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: colors.success,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    },
                    {
                        label: 'Propietarios',
                        data: ownersData,
                        borderColor: colors.primary,
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: colors.primary,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { padding: 15, usePointStyle: true }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 12
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
})();
