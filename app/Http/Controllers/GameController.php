<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameController extends Controller
{
    private const MAX_ROUND = 5;

    private const NEEDED_WINS = 3;

    private const CHOICES = ['rock', 'paper', 'scissors'];

    private const WIN_CONDITION = [
        'rock'     => 'scissors',
        'paper'    => 'rock',
        'scissors' => 'paper',
    ];

    public function index(): View
    {
        return view('home');
    }

    public function start(): RedirectResponse
    {
        session(['game' => [
            'current_round' => 1,
            'max_rounds'    => self::MAX_ROUND,
            'needed_wins'   => self::NEEDED_WINS,
            'score'         => ['player' => 0, 'bot' => 0],
            'history'       => [],
        ]]);

        return redirect()->route('game.play');
    }

    public function play(): View|RedirectResponse
    {
        if (! session()->has('game')) {
            return redirect()->route('home');
        }

        return view('play', ['game' => session('game')]);
    }

    public function move(Request $request): RedirectResponse
    {
        if (! session()->has('game')) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'choice' => ['required', Rule::in(self::CHOICES)],
        ]);

        $game         = session('game');
        $playerChoice = $validated['choice'];
        $botChoice    = self::CHOICES[array_rand(self::CHOICES)];
        $winner       = $this->determineWinner($playerChoice, $botChoice);

        if ($winner === 'player') {
            $game['score']['player']++;
        } elseif ($winner === 'bot') {
            $game['score']['bot']++;
        }

        $game['history'][] = [
            'round'  => $game['current_round'],
            'player' => $playerChoice,
            'bot'    => $botChoice,
            'winner' => $winner,
        ];

        $game['current_round']++;

        session(['game' => $game]);

        if ($game['score']['player'] >= self::NEEDED_WINS) {
            return redirect()->route('game.win');
        }

        if ($game['score']['bot'] >= self::NEEDED_WINS) {
            return redirect()->route('game.lose');
        }

        return redirect()->route('game.play');
    }

    public function win(): View|RedirectResponse
    {
        if (! session()->has('game')) {
            return redirect()->route('home');
        }

        return view('win', ['game' => session('game')]);
    }

    public function lose(): View|RedirectResponse
    {
        if (! session()->has('game')) {
            return redirect()->route('home');
        }

        return view('lose', ['game' => session('game')]);
    }

    public function restart(): RedirectResponse
    {
        session()->forget('game');

        return redirect()->route('home');
    }

    /** @return 'player'|'bot'|'draw' */
    private function determineWinner(string $player, string $bot): string
    {
        if ($player === $bot) {
            return 'draw';
        }

        return self::WIN_CONDITION[$player] === $bot ? 'player' : 'bot';
    }
}