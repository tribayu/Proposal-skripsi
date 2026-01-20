<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IWacana AI Indonesia - Sentiment Analysis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .text-custom-blue { color: #1D9BF0; }
        .bg-custom-blue { background-color: #1D9BF0; }
        .bg-custom-blue-light { background-color: #F0F9FF; }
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
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-slate-500 hover:text-custom-blue font-medium transition">
                <i class="fas fa-chart-line text-sm"></i>
                <span class="text-sm">Dashboard Overview</span>
            </a>
            <a href="{{ route('topic.exploration') }}" class="flex items-center gap-2 text-slate-500 hover:text-custom-blue font-medium transition">
                <i class="fas fa-project-diagram text-sm"></i>
                <span class="text-sm">Topic Exploration</span>
            </a>
            <a href="#" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-custom-blue-light text-custom-blue font-bold transition">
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
        <div class="grid grid-cols-12 gap-8">

            <div class="col-span-8 bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100">
                <h4 class="text-lg font-bold text-slate-800 mb-2">Distribusi Sentimen per Topik</h4>
                <p class="text-sm text-slate-500 mb-8">Menganalisis rincian sentimen untuk area diskusi utama.</p>

                <div class="h-[400px]">
                    <canvas id="sentimentStackedBar"></canvas>
                </div>
            </div>

            <div class="col-span-4 bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col items-center">
                <h4 class="text-lg font-bold text-slate-800 self-start mb-2">Score Kepercayaan Masyarakat</h4>
                <p class="text-sm text-slate-500 self-start mb-12">Indikator sentimen keseluruhan.</p>

                <div class="relative flex items-center justify-center mb-8">
                    <svg class="w-64 h-64 transform -rotate-90">
                        <circle cx="128" cy="128" r="100" stroke="#F1F5F9" stroke-width="12" fill="transparent" />
                        <circle cx="128" cy="128" r="100" stroke="#1D9BF0" stroke-width="12" fill="transparent"
                                stroke-dasharray="628" stroke-dashoffset="220" stroke-linecap="round" />
                    </svg>
                    <span class="absolute text-6xl font-extrabold text-custom-blue">65%</span>
                </div>

                <p class="text-slate-500 font-medium text-lg">Kepercayaan masyarakat saat ini</p>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center mt-auto">
        <p class="text-slate-400 text-xs font-medium tracking-widest uppercase">© 2026 Indonesian AI Discourse. All rights reserved.</p>
    </footer>

    <script>
        // Konfigurasi Stacked Bar Chart Sesuai Referensi
        const ctx = document.getElementById('sentimentStackedBar').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Economy', 'Ethics', 'Technology', 'Education', 'Healthcare', 'Policy', 'Innovation'],
                datasets: [
                    {
                        label: 'Positive',
                        data: [40, 20, 55, 70, 30, 45, 60],
                        backgroundColor: '#22C55E',
                        borderRadius: 4
                    },
                    {
                        label: 'Negative',
                        data: [40, 60, 15, 10, 50, 25, 10],
                        backgroundColor: '#EF4444',
                        borderRadius: 4
                    },
                    {
                        label: 'Neutral',
                        data: [20, 20, 30, 20, 20, 30, 30],
                        backgroundColor: '#64748B',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true, grid: { display: false } },
                    y: { stacked: true, max: 100, ticks: { stepSize: 25 } }
                },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
                }
            }
        });
    </script>
</body>
</html>
