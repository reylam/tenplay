<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $guarded = [];

    public function game_matchs()
    {
        return $this->hasMany(GameMatch::class);
    }
}
