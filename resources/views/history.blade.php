<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Match History — Brutal RPS</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-yellow-300 min-h-screen font-['Space_Grotesk',sans-serif] overflow-x-hidden">
        <section class="max-w-6xl mx-auto px-6 py-12">
            
            {{-- Navigation Back Button --}}
            <div class="mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-black text-yellow-300 font-bold uppercase px-6 py-3 border-4 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-[4px] hover:translate-y-[4px] transition-all duration-100">
                    <span>◀</span> BACK TO BATTLE
                </a>
            </div>

            {{-- Title Block --}}
            <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] p-8 mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h1 class="font-['Black_Han_Sans',sans-serif] text-4xl md:text-5xl uppercase leading-none">
                        MATCH <span class="bg-black text-yellow-300 px-2">HISTORY</span>
                    </h1>
                    <p class="text-black/60 font-bold uppercase tracking-wider mt-2">
                        Complete log of all brutal clashes against the machine.
                    </p>
                </div>
                
                {{-- Global Stats Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 w-full md:w-auto">
                    <div class="bg-white border-4 border-black p-3 text-center shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <span class="block text-xs font-bold uppercase tracking-widest text-black/50">Played</span>
                        <span class="font-['Black_Han_Sans',sans-serif] text-2xl">{{ $stats['total'] }}</span>
                    </div>
                    <div class="bg-emerald-300 border-4 border-black p-3 text-center shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <span class="block text-xs font-bold uppercase tracking-widest text-black/50">Wins</span>
                        <span class="font-['Black_Han_Sans',sans-serif] text-2xl text-emerald-950">{{ $stats['wins'] }}</span>
                    </div>
                    <div class="bg-rose-300 border-4 border-black p-3 text-center shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <span class="block text-xs font-bold uppercase tracking-widest text-black/50">Losses</span>
                        <span class="font-['Black_Han_Sans',sans-serif] text-2xl text-rose-950">{{ $stats['losses'] }}</span>
                    </div>
                    <div class="bg-sky-300 border-4 border-black p-3 text-center shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        <span class="block text-xs font-bold uppercase tracking-widest text-black/50">Win Rate</span>
                        <span class="font-['Black_Han_Sans',sans-serif] text-2xl text-sky-950">{{ $stats['win_rate'] }}%</span>
                    </div>
                </div>
            </div>

            {{-- History List --}}
            @if($matches->isEmpty())
                <div class="bg-white border-4 border-black shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] p-12 text-center">
                    <span class="text-6xl block mb-4">🤖</span>
                    <h2 class="font-['Black_Han_Sans',sans-serif] text-3xl uppercase mb-2">No Battle Records Found</h2>
                    <p class="text-black/60 font-bold uppercase mb-6">The history is completely empty. Will you be the first to fight?</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-black text-yellow-300 font-['Black_Han_Sans',sans-serif] text-xl uppercase px-8 py-4 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,0.25)] hover:shadow-none hover:translate-x-[6px] hover:translate-y-[6px] transition-all duration-100">
                        START GAME ▶
                    </a>
                </div>
            @else
                <div class="flex flex-col gap-6">
                    @foreach($matches as $match)
                        <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] overflow-hidden transition-all duration-100">
                            
                            {{-- Row Summary --}}
                            <div class="p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b-4 border-black">
                                <div class="flex items-center gap-4">
                                    {{-- Status Badge --}}
                                    @if($match->result === 'win')
                                        <span class="bg-emerald-300 border-2 border-black text-black px-3 py-1 font-bold text-xs uppercase tracking-widest shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            👑 WIN
                                        </span>
                                    @else
                                        <span class="bg-rose-300 border-2 border-black text-black px-3 py-1 font-bold text-xs uppercase tracking-widest shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            💀 LOSS
                                        </span>
                                    @endif
                                    
                                    <div>
                                        <span class="text-xs text-black/50 font-bold uppercase tracking-wider">
                                            {{ $match->created_at->diffForHumans() }} ({{ $match->created_at->format('M d, Y H:i') }})
                                        </span>
                                    </div>
                                </div>

                                {{-- Score Display --}}
                                <div class="flex items-center gap-6 w-full md:w-auto justify-between md:justify-end">
                                    <div class="flex items-center gap-4">
                                        <div class="text-center bg-yellow-100 border-2 border-black px-4 py-1 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-black/40">PLAYER</span>
                                            <span class="font-bold text-lg leading-none">{{ $match->player_score }}</span>
                                        </div>
                                        <span class="font-bold text-xl">:</span>
                                        <div class="text-center bg-yellow-100 border-2 border-black px-4 py-1 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-black/40">BOT</span>
                                            <span class="font-bold text-lg leading-none">{{ $match->bot_score }}</span>
                                        </div>
                                    </div>

                                    {{-- Round detail expander button --}}
                                    <button 
                                        onclick="toggleDetails({{ $match->id }})"
                                        class="bg-black text-white hover:bg-yellow-300 hover:text-black border-2 border-black font-bold text-xs uppercase px-4 py-2 transition-colors duration-100"
                                    >
                                        SHOW ROUNDS 🗎
                                    </button>
                                </div>
                            </div>

                            {{-- Detailed Round Logs --}}
                            <div id="details-{{ $match->id }}" class="hidden bg-yellow-50 p-6">
                                <h4 class="font-bold text-xs uppercase tracking-widest text-black/40 mb-4">Round Breakdown</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4">
                                    @php
                                        $choicesEmojis = [
                                            'rock' => '🪨 ROCK',
                                            'paper' => '📄 PAPER',
                                            'scissors' => '✂️ SCISSORS'
                                        ];
                                        
                                        $roundOutcomeColors = [
                                            'player' => 'bg-emerald-100 border-emerald-400 text-emerald-800',
                                            'bot' => 'bg-rose-100 border-rose-400 text-rose-800',
                                            'draw' => 'bg-amber-100 border-amber-400 text-amber-800'
                                        ];
                                    @endphp
                                    
                                    @foreach($match->history as $index => $round)
                                        <div class="border-2 border-black p-4 bg-white shadow-[3px_3px_0px_0px_rgba(0,0,0,1)]">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="font-bold text-xs text-black/50 uppercase">R{{ $index + 1 }}</span>
                                                <span class="text-xs font-bold uppercase px-2 py-0.5 border border-black {{ $round['winner'] === 'player' ? 'bg-emerald-300' : ($round['winner'] === 'bot' ? 'bg-rose-300' : 'bg-amber-200') }}">
                                                    {{ strtoupper($round['winner']) }}
                                                </span>
                                            </div>
                                            <div class="text-xs flex flex-col gap-1 font-semibold uppercase">
                                                <div>👤 {{ $choicesEmojis[$round['player']] ?? $round['player'] }}</div>
                                                <div class="text-black/40">VS</div>
                                                <div>🤖 {{ $choicesEmojis[$round['bot']] ?? $round['bot'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Neo-brutalist Custom Pagination Block --}}
                <div class="mt-10 flex justify-center">
                    <div class="inline-flex border-4 border-black bg-white shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                        @if ($matches->onFirstPage())
                            <span class="px-4 py-3 font-bold text-black/30 border-r-4 border-black cursor-not-allowed select-none">PREV</span>
                        @else
                            <a href="{{ $matches->previousPageUrl() }}" class="px-4 py-3 font-bold text-black border-r-4 border-black hover:bg-black hover:text-yellow-300 transition-colors duration-100">PREV</a>
                        @endif

                        <span class="px-6 py-3 font-bold text-black bg-yellow-300 border-r-4 border-black select-none">
                            PAGE {{ $matches->currentPage() }} OF {{ $matches->lastPage() }}
                        </span>

                        @if ($matches->hasMorePages())
                            <a href="{{ $matches->nextPageUrl() }}" class="px-4 py-3 font-bold text-black hover:bg-black hover:text-yellow-300 transition-colors duration-100">NEXT</a>
                        @else
                            <span class="px-4 py-3 font-bold text-black/30 cursor-not-allowed select-none">NEXT</span>
                        @endif
                    </div>
                </div>
            @endif

        </section>

        <script>
            function toggleDetails(matchId) {
                const element = document.getElementById(`details-${matchId}`);
                if(element) {
                    element.classList.toggle('hidden');
                }
            }
        </script>
    </body>
</html>
