<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameHistory extends Model
{
    protected $guarded = [];

    public function game_match()
    {
        return $this->belongsTo(GameMatch::class);
    }

    public function score()
    {
        return $this->belongsTo(Score::class);
    }
}
