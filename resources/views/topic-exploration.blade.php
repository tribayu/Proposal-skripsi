<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wacana AI Indonesia  - Topic Exploration</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .text-custom-blue {
            color: #1D9BF0;
        }

        .bg-custom-blue {
            background-color: #1D9BF0;
        }

        .bg-custom-blue-light {
            background-color: #F0F9FF;
        }

        /* Bubble Styling agar identik dengan gambar */
        .bubble {
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #334155;
            font-weight: 700;
            font-size: 10px;
            cursor: pointer;
            transition: transform 0.2s;
            position: absolute;
        }

        .bubble:hover {
            transform: scale(1.1);
            filter: brightness(0.9);
        }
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

            <a href="{{ route('topic.exploration') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-custom-blue-light text-custom-blue font-bold transition">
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
        <div class="grid grid-cols-12 gap-6">

            <div class="col-span-9 bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100 min-h-[600px] relative">
                <h4 class="text-lg font-bold text-slate-700 mb-6 uppercase tracking-tight">Bubble Chart (LDA) - Jarak Antar Topik</h4>

                <div class="relative w-full h-[500px] bg-[#F1F5F9]/30 rounded-xl overflow-hidden">
                    <div class="bubble bg-[#FDE68A]" style="width: 100px; height: 100px; top: 15%; left: 25%;">Governance<br>12%</div>
                    <div class="bubble bg-[#6EE7B7]" style="width: 110px; height: 110px; top: 35%; left: 10%;">Social Impact<br>10%</div>
                    <div class="bubble bg-[#FCA5A5]" style="width: 120px; height: 120px; top: 60%; left: 15%;">Ethics<br>15%</div>
                    <div class="bubble bg-[#7DD3FC]" style="width: 140px; height: 140px; top: 25%; left: 45%;">Econom<br>y 20%</div>
                    <div class="bubble bg-[#FF9D72]" style="width: 90px; height: 90px; top: 70%; left: 55%;">Education<br>10%</div>
                    <div class="bubble bg-[#D384E8]" style="width: 160px; height: 160px; top: 45%; left: 70%;">Technolog<br>y 25%</div>
                    <div class="bubble bg-[#64748B] text-white" style="width: 80px; height: 80px; top: 10%; left: 80%;">Healthcare<br>8%</div>
                </div>
            </div>

            <div class="col-span-3 bg-white p-8 rounded-[24px] shadow-[0_4px_20px_rgba(0,0,0,0.03)] border border-slate-100">
                <h4 class="text-lg font-bold text-slate-700 mb-8 leading-tight">Kata kunci Teratas untuk Topik yang dipilih</h4>

                <div id="keyword-content">
                    <p class="text-slate-400 text-sm italic mb-6 text-center">Klik pada gelembung topik untuk melihat kata kuncinya.</p>

                    <div class="mt-4">
                        <h5 class="text-custom-blue font-bold text-lg mb-2">Technology</h5>
                        <p class="text-slate-600 text-xs leading-relaxed font-semibold">
                            : Artificial Intelligence, Machine Learning, Algorithm, Automation, Cloud Computing
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center mt-auto">
        <p class="text-slate-500 text-xs font-medium uppercase tracking-widest">© 2026 Indonesian AI Discourse. All rights reserved.</p>
    </footer>

</body>

</html>
