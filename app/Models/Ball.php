<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ball extends Model
{
    //
    protected $fillable = [
        'match_fixture_id',
        'innings',
        'over',
        'ball',

        'batsman_id',
        'bowler_id',

        'runs',
        'is_wicket',

        'extra_type',   // wide, no_ball, bye, leg_bye
        'extra_runs',

        'commentary'
    ];
    // 🔗 RELATIONS

    public function match()
    {
        return $this->belongsTo(MatchFixture::class, 'match_fixture_id');
    }

    public function batsman()
    {
        return $this->belongsTo(Player::class, 'batsman_id');
    }

    public function bowler()
    {
        return $this->belongsTo(Player::class, 'bowler_id');
    }
}
