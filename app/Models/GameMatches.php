<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['player_score', 'bot_score', 'rounds_played', 'result', 'history'])]
class GameMatches extends Model
{
    protected function casts(): array
    {
        return [
            'history' => 'array',
        ];
    }

    public function scopeWins($query)
    {
        return $query->where('result', 'win');
    }

    public function scopeLosses($query)
    {
        return $query->where('result', 'lose');
    }
}