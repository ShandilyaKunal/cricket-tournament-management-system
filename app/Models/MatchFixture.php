<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchFixture extends Model
{
    //
    protected $fillable = [
    'tournament_id',
    'team1_id',
    'team2_id',
    'match_date',
    'venue',
    'status',
    'round',
    'toss_winner_id',
    'toss_decision',
    'batting_team_id',
    'bowling_team_id'
];

public function team1()
{
    return $this->belongsTo(Franchise::class, 'team1_id');
}

public function team2()
{
    return $this->belongsTo(Franchise::class, 'team2_id');
}

public function tournament()
{
    return $this->belongsTo(Tournament::class);
}
public function score()
{
    return $this->hasOne(Score::class);
}
public function tossWinner()
{
    return $this->belongsTo(Franchise::class, 'toss_winner_id');
}

public function battingTeam()
{
    return $this->belongsTo(Franchise::class, 'batting_team_id');
}

public function bowlingTeam()
{
    return $this->belongsTo(Franchise::class, 'bowling_team_id');
}
}
