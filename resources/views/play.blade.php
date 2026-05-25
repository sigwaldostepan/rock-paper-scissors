<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RPS | Round {{ $game['current_round'] }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-yellow-300 min-h-screen font-['Space_Grotesk',sans-serif] overflow-x-hidden">
        <header class="bg-black border-b-4 border-black px-6 py-4 flex items-center justify-between">
            <span class="font-['Black_Han_Sans',sans-serif] text-yellow-300 text-xl uppercase tracking-wider">
                Rock-Paper-Scissors
            </span>
            <div class="flex items-center gap-4">
                <span class="text-yellow-300/70 text-sm font-bold uppercase tracking-widest">
                    Best of 5
                </span>
                {{-- Quit button --}}
                <form method="POST" action="{{ route('game.restart') }}">
                    @csrf
                    <button
                        id="quit-btn"
                        type="submit"
                        class="bg-yellow-300 text-black text-xs font-bold uppercase tracking-widest px-3 py-1 border-2 border-yellow-300 hover:bg-transparent hover:text-yellow-300 transition-colors duration-100"
                    >
                        QUIT
                    </button>
                </form>
            </div>
        </header>

        <div class="max-w-2xl mx-auto px-6 py-10 flex flex-col gap-6">
            <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000]">
                {{-- Header --}}
                <div class="bg-black px-6 py-2 flex justify-between items-center">
                    <span class="text-yellow-300 text-xs font-bold uppercase tracking-widest">
                        Round {{ $game['current_round'] }}
                    </span>
                    <span class="text-yellow-300/60 text-xs font-bold uppercase">
                        First to {{ $game['needed_wins'] }} wins
                    </span>
                </div>
                {{-- Scores --}}
                <div class="grid grid-cols-3 divide-x-4 divide-black">
                    {{-- Player --}}
                    <div class="p-6 text-center">
                        <div class="text-xs font-bold uppercase tracking-widest text-black/50 mb-2">You</div>
                        <div
                            id="player-score"
                            class="font-['Black_Han_Sans',sans-serif] text-6xl text-black leading-none"
                        >
                            {{ $game['score']['player'] }}
                        </div>
                    </div>
                    {{-- VS --}}
                    <div class="p-6 text-center flex items-center justify-center">
                        <span class="font-['Black_Han_Sans',sans-serif] text-2xl text-black/30 uppercase">VS</span>
                    </div>
                    {{-- Bot --}}
                    <div class="p-6 text-center">
                        <div class="text-xs font-bold uppercase tracking-widest text-black/50 mb-2">Bot 🤖</div>
                        <div
                            id="bot-score"
                            class="font-['Black_Han_Sans',sans-serif] text-6xl text-black leading-none"
                        >
                            {{ $game['score']['bot'] }}
                        </div>
                    </div>
                </div>
                {{-- Win progress pips --}}
                <div class="border-t-4 border-black px-6 py-3 flex items-center justify-between">
                    <div class="flex gap-1">
                        @for ($i = 0; $i < $game['needed_wins']; $i++)
                            <span class="w-4 h-4 border-2 border-black {{ $i < $game['score']['player'] ? 'bg-black' : 'bg-white' }}"></span>
                        @endfor
                    </div>
                    <div class="flex gap-1">
                        @for ($i = 0; $i < $game['needed_wins']; $i++)
                            <span class="w-4 h-4 border-2 border-black {{ $i < $game['score']['bot'] ? 'bg-black' : 'bg-white' }}"></span>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Moves --}}
            <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000]">
                <div class="bg-black px-6 py-2">
                    <span class="text-yellow-300 text-xs font-bold uppercase tracking-widest">⚔️ Choose your weapon</span>
                </div>
                <div class="p-6 grid grid-cols-3 gap-4">
                    @foreach ([
                        'rock'     => ['emoji' => '🪨', 'label' => 'ROCK'],
                        'paper'    => ['emoji' => '📄', 'label' => 'PAPER'],
                        'scissors' => ['emoji' => '✂️', 'label' => 'SCISSORS'],
                    ] as $move => $meta)
                        <form method="POST" action="{{ route('game.move') }}">
                            @csrf
                            <input type="hidden" name="choice" value="{{ $move }}">
                            <button
                                id="btn-{{ $move }}"
                                type="submit"
                                class="move-btn w-full flex flex-col items-center gap-2 bg-yellow-300 border-4 border-black py-6 font-['Black_Han_Sans',sans-serif] uppercase tracking-wider text-black shadow-[6px_6px_0px_0px_#000] hover:shadow-[2px_2px_0px_0px_#000] hover:translate-x-[4px] hover:translate-y-[4px] transition-all duration-100 active:shadow-none active:translate-x-[6px] active:translate-y-[6px]"
                            >
                                <span class="text-4xl">{{ $meta['emoji'] }}</span>
                                <span class="text-sm">{{ $meta['label'] }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            @if (count($game['history']) > 0)
                @php $last = end($game['history']); @endphp
                @php
                    $emojis = ['rock' => '🪨', 'paper' => '📄', 'scissors' => '✂️'];
                    $resultLabel = match($last['winner']) {
                        'player' => ['text' => 'YOU WIN THE ROUND', 'bg' => 'bg-black', 'color' => 'text-yellow-300'],
                        'bot'    => ['text' => 'BOT WINS THE ROUND', 'bg' => 'bg-black', 'color' => 'text-red-400'],
                        default  => ['text' => "IT'S A DRAW", 'bg' => 'bg-black', 'color' => 'text-white'],
                    };
                @endphp
                <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000]">
                    <div class="{{ $resultLabel['bg'] }} px-6 py-2 flex items-center justify-between">
                        <span class="{{ $resultLabel['color'] }} text-xs font-bold uppercase tracking-widest">
                            Round {{ $last['round'] }} — {{ $resultLabel['text'] }}
                        </span>
                    </div>
                    <div class="p-6 grid grid-cols-3 items-center gap-4">
                        <div class="text-center">
                            <div class="text-xs font-bold uppercase tracking-widest text-black/50 mb-1">You played</div>
                            <div class="text-5xl">{{ $emojis[$last['player']] }}</div>
                            <div class="text-sm font-bold uppercase mt-1">{{ $last['player'] }}</div>
                        </div>
                        <div class="text-center font-['Black_Han_Sans',sans-serif] text-xl text-black/30">VS</div>
                        <div class="text-center">
                            <div class="text-xs font-bold uppercase tracking-widest text-black/50 mb-1">Bot played</div>
                            <div class="text-5xl">{{ $emojis[$last['bot']] }}</div>
                            <div class="text-sm font-bold uppercase mt-1">{{ $last['bot'] }}</div>
                        </div>
                    </div>
                </div>
            @endif

            @if (count($game['history']) > 1)
                <details class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] group">
                    <summary class="bg-black px-6 py-2 cursor-pointer flex items-center justify-between list-none">
                        <span class="text-yellow-300 text-xs font-bold uppercase tracking-widest">
                            📋 Round History ({{ count($game['history']) }} rounds)
                        </span>
                        <span class="text-yellow-300 text-xs font-bold group-open:rotate-180 transition-transform duration-150">▼</span>
                    </summary>
                    <div class="divide-y-2 divide-black/10">
                        @foreach (array_reverse($game['history']) as $round)
                            @php
                                $emojis = ['rock' => '🪨', 'paper' => '📄', 'scissors' => '✂️'];
                                $badge = match($round['winner']) {
                                    'player' => 'bg-black text-yellow-300',
                                    'bot'    => 'bg-black text-red-400',
                                    default  => 'bg-black text-white',
                                };
                                $label = match($round['winner']) {
                                    'player' => 'W',
                                    'bot'    => 'L',
                                    default  => 'D',
                                };
                            @endphp
                            <div class="px-6 py-3 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase text-black/40">R{{ $round['round'] }}</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-xl">{{ $emojis[$round['player']] }}</span>
                                    <span class="text-xs text-black/30 font-bold">vs</span>
                                    <span class="text-xl">{{ $emojis[$round['bot']] }}</span>
                                </div>
                                <span class="text-xs font-bold uppercase tracking-widest px-2 py-0.5 border-2 border-black {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endif

        </div>

    </body>
</html>
