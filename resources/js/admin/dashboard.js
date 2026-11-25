document.addEventListener('DOMContentLoaded', function() {
    // Grafik tren pendapatan.
    var revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        var revLabels = JSON.parse(revenueCtx.getAttribute('data-labels') || '[]');
        var revValues = JSON.parse(revenueCtx.getAttribute('data-values') || '[]');

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revLabels,
                datasets: [{
                    label: "Pendapatan (Rp)",
                    lineTension: 0.3,
                    backgroundColor: "rgba(13, 110, 253, 0.08)",
                    borderColor: "#0d6efd",
                    pointRadius: 3,
                    pointBackgroundColor: "#0d6efd",
                    pointBorderColor: "#0d6efd",
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#0d6efd",
                    pointHoverBorderColor: "#0d6efd",
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    data: revValues,
                    fill: true,
                }],
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        title: { display: true, text: 'Tanggal' },
                        ticks: {
                            autoSkip: false,
                            maxRotation: 0,
                            minRotation: 0,
                            font: { size: 10 }
                        }
                    },
                    y: {
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: { borderDash: [2, 2], drawBorder: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp ' + context.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    }

    // Grafik tren penyewaan.
    var ordersCtx = document.getElementById('ordersChart');
    if (ordersCtx) {
        var ordLabels = JSON.parse(ordersCtx.getAttribute('data-labels') || '[]');
        var ordValues = JSON.parse(ordersCtx.getAttribute('data-values') || '[]');

        new Chart(ordersCtx, {
            type: 'line',
            data: {
                labels: ordLabels,
                datasets: [{
                    label: "Total Penyewaan",
                    lineTension: 0.3,
                    backgroundColor: "rgba(13, 110, 253, 0.08)",
                    borderColor: "#0d6efd",
                    pointRadius: 3,
                    pointBackgroundColor: "#0d6efd",
                    pointBorderColor: "#0d6efd",
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "#0d6efd",
                    pointHoverBorderColor: "#0d6efd",
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    data: ordValues,
                    fill: true,
                }],
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        title: { display: true, text: 'Tanggal' },
                        ticks: {
                            autoSkip: false,
                            maxRotation: 0,
                            minRotation: 0,
                            font: { size: 10 }
                        }
                    },
                    y: {
                        ticks: {
                            precision: 0,
                            callback: function(value) {
                                return value + ' transaksi';
                            }
                        },
                        grid: { borderDash: [2, 2], drawBorder: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Penyewaan: ' + context.raw + ' transaksi';
                            }
                        }
                    }
                }
            }
        });
    }
});
