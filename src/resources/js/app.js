
import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', function () {

    const dataElement = document.getElementById('chart-data');

    // Hentikan jika bukan halaman dashboard
    if (!dataElement) return;

    const data = JSON.parse(dataElement.textContent);

    const bulan = [
        'Januari', 'Februari', 'Maret',
        'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September',
        'Oktober', 'November', 'Desember'
    ];

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    // 1. Grafik Batang Pemasukan dan Pengeluaran
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',

        data: {
            labels: bulan,

            datasets: [
                {
                    label: 'Pemasukan',
                    data: data.income,
                    backgroundColor: '#22c55e',
                    borderRadius: 5
                },
                {
                    label: 'Pengeluaran',
                    data: data.expense,
                    backgroundColor: '#ef4444',
                    borderRadius: 5
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                tooltip: {
                    callbacks: {
                        label: context =>
                            context.dataset.label + ': ' +
                            rupiah.format(context.raw)
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => rupiah.format(value)
                    }
                }
            }
        }
    });

    // 2. Diagram Lingkaran Pengeluaran Kategori
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',

        data: {
            labels: data.categoryLabels,

            datasets: [{
                data: data.categoryTotals,
                backgroundColor: [
                    '#6366f1',
                    '#22c55e',
                    '#f59e0b',
                    '#ef4444',
                    '#06b6d4',
                    '#a855f7',
                    '#ec4899'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: context =>
                            context.label + ': ' +
                            rupiah.format(context.raw)
                    }
                }
            }
        }
    });

    // 3. Grafik Garis Perkembangan Saldo
    new Chart(document.getElementById('balanceChart'), {
        type: 'line',

        data: {
            labels: bulan,

            datasets: [{
                label: 'Saldo',
                data: data.balance,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.12)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#6366f1'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                tooltip: {
                    callbacks: {
                        label: context =>
                            'Saldo: ' + rupiah.format(context.raw)
                    }
                }
            },

            scales: {
                y: {
                    ticks: {
                        callback: value => rupiah.format(value)
                    }
                }
            }
        }
    });

});
