@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #0b2e13; /* Hijau tua latar belakang */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #eaffea; /* Lebih terang untuk teks umum */
    }

    h2 {
        text-align: center;
        color: #aaffaa;
        text-shadow: 0 0 15px #00ff88;
        margin-bottom: 30px;
    }

    #chart-container {
        max-width: 800px;
        margin: auto;
        padding: 20px;
        background-color: #143d1f;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0, 255, 100, 0.3);
    }

    canvas {
        background-color: #ffffff; /* Ubah jadi putih agar angka lebih kontras */
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 255, 100, 0.3);
    }
</style>

<h2>📊 Grafik Pengunjung Per Hari</h2>

<div id="chart-container">
    <canvas id="myChart" width="400" height="200"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const rawData = {!! json_encode($data) !!};

    const groupedData = {};
    rawData.forEach(item => {
        const tanggal = item.tanggal;
        const total = item.total;
        if (groupedData[tanggal]) {
            groupedData[tanggal] += total;
        } else {
            groupedData[tanggal] = total;
        }
    });

    const labels = Object.keys(groupedData);
    const totals = Object.values(groupedData);

    const ctx = document.getElementById('myChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Pengunjung Per Hari',
                data: totals,
                borderColor: '#00cc66',
                backgroundColor: 'rgba(0, 255, 100, 0.15)',
                pointBackgroundColor: '#00ff88',
                pointBorderColor: '#006400',
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#00ffcc',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#ffffff',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#ffffff',
                    titleColor: '#006400',
                    bodyColor: '#006400',
                    borderColor: '#00cc66',
                    borderWidth: 1,
                    titleFont: { weight: 'bold' },
                    bodyFont: { weight: 'bold' }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#000000', // Ubah warna angka jadi hitam
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#000000', // Angka sumbu Y jadi lebih kontras
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                }
            }
        }
    });
</script>
@endsection
