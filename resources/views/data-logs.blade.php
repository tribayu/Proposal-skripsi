<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wacana AI Indonesia - Data Logs & Filter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .text-custom-blue { color: #1D9BF0; }
        .bg-custom-blue { background-color: #1D9BF0; }
        .bg-custom-blue-light { background-color: #F0F9FF; }

        /* Badge Styles sesuai Desain Skripsi */
        .badge-positive { background-color: #F0FDF4; color: #166534; padding: 4px 12px; border-radius: 99px; font-weight: 600; font-size: 11px; display: inline-block; min-width: 80px; }
        .badge-negative { background-color: #FEF2F2; color: #991B1B; padding: 4px 12px; border-radius: 99px; font-weight: 600; font-size: 11px; display: inline-block; min-width: 80px; }
        .badge-neutral { background-color: #F8FAFC; color: #475569; padding: 4px 12px; border-radius: 99px; font-weight: 600; font-size: 11px; display: inline-block; min-width: 80px; }

        /* Topic Tag Style LDA */
        .topic-tag { background-color: #E0F2FE; color: #0369A1; padding: 4px 12px; border-radius: 99px; font-weight: 600; font-size: 11px; }
        .table-container { box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #F1F5F9; }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex flex-col">

    <nav class="bg-white border-b border-slate-200 px-10 py-3 flex items-center sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-custom-blue p-2 rounded-lg">
                <i class="fas fa-comment-dots text-white text-lg"></i>
            </div>
            <span class="text-xl font-bold text-custom-blue tracking-tight">Wacana AI Indonesia</span>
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
            <a href="{{ route('sentiment.analysis') }}" class="flex items-center gap-2 text-slate-500 hover:text-custom-blue font-medium transition">
                <i class="fas fa-wave-square text-sm"></i>
                <span class="text-sm">Sentiment Analysis</span>
            </a>
            <a href="{{ route('data.logs') }}" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-custom-blue-light text-custom-blue font-bold transition">
                <i class="fas fa-filter text-sm"></i>
                <span class="text-sm">Data Logs & Filter</span>
            </a>
        </div>
    </nav>

    <main class="flex-grow p-10 max-w-[1440px] mx-auto w-full">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Data Logs & Filter</h2>
        <p class="text-slate-500 mb-8 text-sm">Jelajahi dan saring komentar mentah yang telah diproses, label topik, dan analisis sentimen.</p>

        <form action="{{ route('data.logs') }}" method="GET" class="bg-white p-6 rounded-2xl table-container mb-8">
            <h4 class="font-bold text-slate-700 mb-4 text-sm">Filter Data</h4>
            <div class="flex flex-wrap gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sentiment Type</label>
                    <select name="sentiment" class="border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-sky-500 w-48 bg-slate-50/50">
                        <option value="All">All</option>
                        <option value="Positive" {{ request('sentiment') == 'Positive' ? 'selected' : '' }}>Positive</option>
                        <option value="Negative" {{ request('sentiment') == 'Negative' ? 'selected' : '' }}>Negative</option>
                        <option value="Neutral" {{ request('sentiment') == 'Neutral' ? 'selected' : '' }}>Neutral</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Topic Label</label>
                    <select name="topic" class="border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-sky-500 w-48 bg-slate-50/50">
                        <option value="All">All</option>
                        <option value="Job Impact" {{ request('topic') == 'Job Impact' ? 'selected' : '' }}>Job Impact</option>
                        <option value="Ethics" {{ request('topic') == 'Ethics' ? 'selected' : '' }}>Ethics</option>
                        <option value="Innovation" {{ request('topic') == 'Innovation' ? 'selected' : '' }}>Innovation</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">News Source</label>
                    <select name="source" class="border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-sky-500 w-48 bg-slate-50/50">
                        <option value="All">All</option>
                        <option value="Kompas.com" {{ request('source') == 'Kompas.com' ? 'selected' : '' }}>Kompas.com</option>
                        <option value="Detik.com" {{ request('source') == 'Detik.com' ? 'selected' : '' }}>Detik.com</option>
                        <option value="Tempo.co" {{ request('source') == 'Tempo.co' ? 'selected' : '' }}>Tempo.co</option>
                    </select>
                </div>
                <button type="submit" class="self-end bg-custom-blue text-white px-8 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-600 transition shadow-lg shadow-blue-100 h-[42px]">
                    Apply Filters
                </button>
            </div>
        </form>

        <div class="bg-white rounded-[24px] table-container overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Date</th>
                        <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Source</th>
                        <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Cleaned Comment</th>
                        <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Topic Label</th>
                        <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em] text-center">Sentiment Label</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($comments as $comment)
                    <tr class="hover:bg-slate-50/30 transition">
                        <td class="px-8 py-5 text-sm text-slate-600">{{ $comment->date }}</td>
                        <td class="px-8 py-5 text-sm text-slate-600 font-medium">{{ $comment->source }}</td>
                        <td class="px-8 py-5 text-sm text-slate-600">{{ $comment->cleaned_comment }}</td>
                        <td class="px-8 py-5"><span class="topic-tag">{{ $comment->topic_label }}</span></td>
                        <td class="px-8 py-5 text-center">
                            <span class="badge-{{ strtolower($comment->sentiment_label) }}">
                                {{ $comment->sentiment_label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-400 italic">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-8 py-6 bg-white border-t border-slate-50 flex items-center justify-end">
                <nav class="flex items-center gap-2">
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">
                        <i class="fas fa-angle-double-left text-[10px]"></i>
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">
                        <i class="fas fa-angle-left text-[10px]"></i>
                    </button>

                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-custom-blue text-white font-bold text-xs shadow-md shadow-blue-100">1</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 font-medium text-xs hover:bg-slate-50 transition">2</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 font-medium text-xs hover:bg-slate-50 transition">3</button>

                    <span class="text-slate-400 text-xs px-1">...</span>

                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 font-medium text-xs hover:bg-slate-50 transition">12</button>

                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition">
                        <i class="fas fa-angle-right text-[10px]"></i>
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 transition">
                        <i class="fas fa-angle-double-right text-[10px]"></i>
                    </button>
                </nav>
            </div>
        </div>
    </main>

    <footer class="mt-20 py-10 border-t border-slate-200 bg-white">
        <div class="max-w-[1440px] mx-auto px-10">
            <p class="text-slate-400 text-[10px] font-semibold tracking-[0.3em] text-center uppercase">
                &copy; 2026 Indonesian AI Discourse. All Rights Reserved.
            </p>
        </div>
    </footer>

</body>
</html>
