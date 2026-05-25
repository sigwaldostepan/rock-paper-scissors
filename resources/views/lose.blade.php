<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>You Lost 💀</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-black min-h-screen font-['Space_Grotesk',sans-serif] flex flex-col items-center justify-center px-6 py-20 overflow-x-hidden">

        {{-- Decorative background cards --}}
        <div class="absolute top-8 left-8 bg-yellow-300 border-4 border-yellow-300 shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] p-4 text-4xl rotate-[-12deg] select-none hidden md:block">💀</div>
        <div class="absolute top-16 right-10 bg-yellow-300 border-4 border-yellow-300 shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] p-4 text-4xl rotate-[8deg] select-none hidden md:block">😭</div>
        <div class="absolute bottom-16 left-10 bg-yellow-300 border-4 border-yellow-300 shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] p-4 text-4xl rotate-[10deg] select-none hidden md:block">🤖</div>
        <div class="absolute bottom-10 right-8 bg-yellow-300 border-4 border-yellow-300 shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] p-4 text-4xl rotate-[-6deg] select-none hidden md:block">🗑️</div>

        {{-- Main result card --}}
        <div class="relative z-10 bg-white border-4 border-yellow-300 shadow-[12px_12px_0px_0px_rgba(253,224,71,0.5)] max-w-lg w-full">

            {{-- Lose banner header --}}
            <div class="bg-yellow-300 px-6 py-4 text-center border-b-4 border-black">
                <h1 class="font-['Black_Han_Sans',sans-serif] text-4xl md:text-5xl text-black uppercase tracking-wider">
                    💀 YOU LOST 💀
                </h1>
            </div>

            <div class="p-8 md:p-10">

                {{-- Taunt --}}
                <p class="text-center font-bold text-black text-lg mb-2">
                    Bot says:
                </p>
                <div class="bg-black text-yellow-300 border-4 border-black p-4 mb-8 text-center font-bold text-sm italic shadow-[4px_4px_0px_0px_rgba(253,224,71,0.5)]">
                    "bro really thought they could win 💀"
                </div>

                {{-- Score breakdown --}}
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-white border-4 border-black p-4 text-center shadow-[4px_4px_0px_0px_#000]">
                        <div class="text-xs font-bold uppercase tracking-widest text-black/60 mb-1">Your Score</div>
                        <div class="font-['Black_Han_Sans',sans-serif] text-6xl text-black leading-none">
                            {{ $game['score']['player'] }}
                        </div>
                    </div>
                    <div class="bg-yellow-300 border-4 border-black p-4 text-center shadow-[4px_4px_0px_0px_#000]">
                        <div class="text-xs font-bold uppercase tracking-widest text-black/60 mb-1">Bot Score 🤖</div>
                        <div class="font-['Black_Han_Sans',sans-serif] text-6xl text-black leading-none">
                            {{ $game['score']['bot'] }}
                        </div>
                    </div>
                </div>

                {{-- Round summary --}}
                <div class="border-4 border-black mb-8">
                    <div class="bg-black px-4 py-2">
                        <span class="text-yellow-300 text-xs font-bold uppercase tracking-widest">📋 Match Summary</span>
                    </div>
                    <div class="divide-y-2 divide-black/10">
                        @foreach ($game['history'] as $round)
                            @php
                                $emojis = ['rock' => '🪨', 'paper' => '📄', 'scissors' => '✂️'];
                                $badge  = match($round['winner']) {
                                    'player' => ['cls' => 'bg-black text-yellow-300', 'label' => 'WIN'],
                                    'bot'    => ['cls' => 'bg-black text-red-400',    'label' => 'LOSS'],
                                    default  => ['cls' => 'bg-black text-white',       'label' => 'DRAW'],
                                };
                            @endphp
                            <div class="px-4 py-2 flex items-center justify-between text-sm">
                                <span class="text-black/40 font-bold uppercase text-xs">R{{ $round['round'] }}</span>
                                <div class="flex items-center gap-2">
                                    <span>{{ $emojis[$round['player']] }}</span>
                                    <span class="text-black/30 text-xs">vs</span>
                                    <span>{{ $emojis[$round['bot']] }}</span>
                                </div>
                                <span class="text-xs font-bold uppercase px-2 py-0.5 border-2 border-black {{ $badge['cls'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Skill issue label --}}
                <p class="text-center text-black/40 text-sm font-bold uppercase tracking-widest mb-6">
                    Skill issue.
                </p>

                <div class="flex flex-col gap-4">
                    <a
                        href="{{ route('game.history') }}"
                        class="w-full bg-white hover:bg-yellow-300 text-black font-['Black_Han_Sans',sans-serif] text-2xl uppercase tracking-wider py-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[4px] hover:translate-y-[4px] transition-all duration-100 flex items-center justify-center gap-3"
                    >
                        <span>🏆 VIEW BATTLE LOGS</span>
                    </a>

                    {{-- Try again button --}}
                    <form method="POST" action="{{ route('game.restart') }}">
                        @csrf
                        <button
                            id="try-again-btn"
                            type="submit"
                            class="w-full bg-yellow-300 text-black font-['Black_Han_Sans',sans-serif] text-2xl md:text-3xl uppercase tracking-wider py-5 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,0.4)] hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,0.4)] hover:translate-x-[4px] hover:translate-y-[4px] transition-all duration-100 flex items-center justify-center gap-3"
                        >
                            <span>TRY AGAIN</span>
                            <span>↺</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </body>
</html>
