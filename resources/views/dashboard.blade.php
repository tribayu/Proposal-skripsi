<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wacana AI Indonesia - Dashboard Overview</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom Blue untuk akurasi 100% sesuai gambar */
        .text-custom-blue {
            color: #1D9BF0;
        }

        .bg-custom-blue {
            background-color: #1D9BF0;
        }

        .bg-custom-blue-light {
            background-color: #F0F9FF;
        }

        /* Biru sangat muda untuk active state */
    </style>
</head>

<body class="bg-[#F8FAFC] min-h-screen flex flex-col">

    <nav class="bg-white border-b border-slate-200 px-10 py-3 flex items-center sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-custom-blue p-2 rounded-lg">
                <i class="fas fa-comment-dots text-white text-lg"></i>
            </div>
            <span class="text-xl font-bold text-custom-blue">Wacana AI Indonesia</span>
        </div>

        <div class="flex items-center gap-6 ml-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-custom-blue-light text-custom-blue font-bold">
                <i class="fas fa-chart-line text-sm"></i>
                <span class="text-sm">Dashboard Overview</span>
            </a>
            <a href="{{ route('topic.exploration') }}" class="flex items-center gap-2 text-slate-500 hover:text-custom-blue font-medium transition">
                <i class="fas fa-project-diagram text-sm"></i>
                <span class="text-sm">Topic Exploration</span>
            </a>
            <a href="{{ route('sentiment.analysis') }}" class="flex items-center gap-2 ...">
                <i class="fas fa-wave-square text-sm"></i>
                <span class="text-sm">Sentiment Analysis</span>
            </a>
            <a href="{{ route('data.logs') }}" class="flex items-center gap-2 text-slate-500 hover:text-custom-blue font-medium transition">
                <i class="fas fa-filter text-sm"></i>
                <span class="text-sm">Data Logs & Filter</span>
            </a>
        </div>
    </nav>

    <main class="flex-grow p-10 max-w-[1440px] mx-auto w-full">
        <h2 class="text-2xl font-bold text-slate-800 mb-8">Dashboard Overview</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            <div class="bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100">
                <div class="flex items-center gap-3 mb-4 text-custom-blue">
                    <i class="fas fa-comment"></i>
                    <span class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Total Comments</span>
                </div>
                <h3 class="text-4xl font-extrabold text-slate-800">12.5K</h3>
            </div>
            <div class="bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100">
                <div class="flex items-center gap-3 mb-4 text-custom-blue">
                    <i class="fas fa-scale-balanced"></i>
                    <span class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Overall Sentiment</span>
                </div>
                <h3 class="text-4xl font-extrabold text-slate-800">Mixed</h3>
            </div>
            <div class="bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100">
                <div class="flex items-center gap-3 mb-4 text-custom-blue">
                    <i class="fas fa-briefcase"></i>
                    <span class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Top Topic</span>
                </div>
                <h3 class="text-4xl font-extrabold text-slate-800">Job Impact</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100">
                <h4 class="text-lg font-bold text-slate-700 mb-6 uppercase tracking-tight">Comment Volume Trend</h4>
                <div class="h-[300px]">
                    <canvas id="commentTrend"></canvas>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col items-center">
                <h4 class="text-lg font-bold text-slate-700 mb-6 self-start uppercase tracking-tight">Overall Sentiment Distribution</h4>
                <div class="w-full max-w-[320px]">
                    <canvas id="sentimentDonut"></canvas>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#F1F5F9] border-t border-slate-200 py-6 text-center">
        <p class="text-slate-500 text-xs font-medium uppercase tracking-widest">© 2026 Indonesian AI Discourse. All rights reserved.</p>
    </footer>

    <script>
        Chart.register(ChartDataLabels);

        // Line Chart
        new Chart(document.getElementById('commentTrend'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Comments',
                    data: [1500, 2100, 3000, 2500, 2800, 3200],
                    borderColor: '#1D9BF0',
                    backgroundColor: 'rgba(29, 155, 240, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    datalabels: {
                        display: false
                    }
                }
            }
        });

        // Donut Chart
        new Chart(document.getElementById('sentimentDonut'), {
            type: 'doughnut',
            data: {
                labels: ['Positif', 'Negatif', 'Netral'],
                datasets: [{
                    data: [40, 30, 30],
                    backgroundColor: ['#22C55E', '#EF4444', '#64748B'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 25,
                            font: {
                                weight: '600'
                            }
                        }
                    },
                    datalabels: {
                        display: true,
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 12
                        },
                        formatter: (val, ctx) => ctx.chart.data.labels[ctx.dataIndex] + '\n' + val + '%',
                        textAlign: 'center'
                    }
                }
            }
        });
    </script>
</body>

</html>
