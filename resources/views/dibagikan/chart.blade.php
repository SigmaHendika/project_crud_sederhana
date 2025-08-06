@extends('frontend.admin')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-12 col-md-10 d-flex justify-content-center">
            <div class="card shadow-lg border-0 w-100" style="max-width:900px;">
                <div class="card-body">
                    <h4 class="text-center mb-4" style="font-weight:bold; color:#ffb347;">Grafik Donasi Makanan & Minuman</h4>
                    <div style="width:100%; display:flex; justify-content:center; height:400px;">
                        <canvas id="myChart" style="max-width:800px; width:100%; height:100%"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Gradient color for bars
        const ctx = document.getElementById('myChart').getContext('2d');
        const orangeGradient = ctx.createLinearGradient(0, 0, 0, 400);
        orangeGradient.addColorStop(0, '#ffb347');
        orangeGradient.addColorStop(1, '#ff9900');
        const greenGradient = ctx.createLinearGradient(0, 0, 0, 400);
        greenGradient.addColorStop(0, '#77dd77');
        greenGradient.addColorStop(1, '#44bb66');

        // Ambil data dari controller
        let chartData = @json($chartData);

        // Ubah warna dataset jika hanya dua bar
        if(chartData.datasets && chartData.datasets[0]) {
            chartData.datasets[0].backgroundColor = [orangeGradient, greenGradient];
            chartData.datasets[0].borderRadius = 12;
            chartData.datasets[0].borderWidth = 2;
            chartData.datasets[0].borderColor = ['#ffb347', '#77dd77'];
            chartData.datasets[0].hoverBackgroundColor = ['#ff9900', '#44bb66'];
        }

        const myChart = new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#ffb347',
                        bodyColor: '#333',
                        borderColor: '#ffb347',
                        borderWidth: 1,
                        padding: 12
                    }
                },
                animation: {
                    duration: 1200,
                    easing: 'easeOutBounce'
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#333',
                            font: {
                                weight: 'bold'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#eee'
                        },
                        ticks: {
                            color: '#333'
                        }
                    }
                }
            }
        });
    </script>
@endsection