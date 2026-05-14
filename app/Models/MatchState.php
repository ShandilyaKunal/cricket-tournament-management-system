<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchState extends Model
{
    //
    protected $fillable = [
        'match_id',
        'innings',
        'batting_mode',
        'striker_id',
        'non_striker_id',
        'bowler_id'
    ];

    public function striker(){
        return $this->belongsTo(Player::class,'striker_id');
    }

    public function nonStriker(){
        return $this->belongsTo(Player::class,'non_striker_id');
    }

    public function bowler(){
        return $this->belongsTo(Player::class,'bowler_id');
    }
}
