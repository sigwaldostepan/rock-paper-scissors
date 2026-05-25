<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Brutal RPS — A Rock-Paper-Scissors web game with a Neo-brutalism design. Beat the bot!">

        <title>RPS | Rock Paper Scissors</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-yellow-300 min-h-screen font-['Space_Grotesk',sans-serif] overflow-x-hidden">
        <section class="relative min-h-screen flex flex-col items-center justify-center px-6 py-20">
            <div class="absolute top-12 left-8 bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] p-4 text-4xl rotate-[-8deg] select-none hidden md:block">
                🪨
            </div>
            <div class="absolute top-24 right-10 bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] p-4 text-4xl rotate-[6deg] select-none hidden md:block">
                ✂️
            </div>
            <div class="absolute bottom-20 left-12 bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] p-4 text-4xl rotate-[10deg] select-none hidden md:block">
                📄
            </div>
            <div class="absolute bottom-16 right-8 bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] p-4 text-4xl rotate-[-5deg] select-none hidden md:block">
                🤖
            </div>

            {{-- Main CTA card --}}
            <div class="relative z-10 bg-white border-4 border-black shadow-[12px_12px_0px_0px_#000] max-w-2xl w-full">

                {{-- Card header bar --}}
                <div class="bg-black px-6 py-3 flex items-center justify-between">
                    <span class="text-yellow-300 text-xs font-bold uppercase tracking-widest">
                        ROCK-PAPER-SCISSORS
                    </span>
                    <a href="{{ route('game.history') }}" class="text-yellow-300 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors duration-100">
                        🏆 BATTLE LOGS
                    </a>
                </div>

                <div class="p-8 md:p-12">

                    {{-- Headline --}}
                    <h1 class="font-['Black_Han_Sans',sans-serif] text-5xl md:text-7xl leading-none uppercase mb-8">
                        <span class="text-black">ROCK</span>
                        <span class="bg-black text-yellow-300 px-2">PAPER</span>
                        <span class="text-black">SCISSORS</span>
                    </h1>

                    <form id="start-game-form" action="{{ route('game.start') }}" method="POST" class="flex flex-col gap-6">
                        @csrf

                        <button
                            id="start-game-btn"
                            type="submit"
                            class="w-full bg-black text-yellow-300 font-['Black_Han_Sans',sans-serif] text-3xl md:text-4xl uppercase tracking-wider py-5 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,0.25)] hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,0.25)] hover:translate-x-[4px] hover:translate-y-[4px] transition-all duration-100 flex items-center justify-center gap-3"
                        >
                            <span>START GAME</span>
                            <span class="text-2xl">▶</span>
                        </button>
                    </form>

                </div>
            </div>

            {{-- Feature pills below card --}}
            <div class="relative z-10 flex flex-wrap gap-3 justify-center mt-8">
                @foreach (['✊ Rock', '📄 Paper', '✂️ Scissors'] as $item)
                    <span class="bg-black text-yellow-300 font-bold text-sm uppercase tracking-wider px-4 py-2 border-2 border-black shadow-[3px_3px_0px_0px_rgba(255,255,255,0.5)]">
                        {{ $item }}
                    </span>
                @endforeach
            </div>

        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const labels = document.querySelectorAll('.best-of-label');
                const radios = document.querySelectorAll('input[name="best_of"]');

                function updateSelectedState() {
                    labels.forEach(label => {
                        const radio = label.querySelector('input[type="radio"]');
                        if (radio && radio.checked) {
                            label.classList.add('bg-black', 'text-yellow-300');
                            label.classList.remove('bg-yellow-300', 'text-black');
                        } else {
                            label.classList.remove('bg-black', 'text-yellow-300');
                            label.classList.add('bg-yellow-300', 'text-black');
                        }
                    });
                }

                radios.forEach(radio => {
                    radio.addEventListener('change', updateSelectedState);
                });

                // Initial state
                updateSelectedState();
            });
        </script>

        {{-- Ticker animation keyframes --}}
        <style>
            @keyframes ticker {
                0%   { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
        </style>

    </body>
</html>
