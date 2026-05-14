<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    //
    protected $fillable = [
    'match_fixture_id',
    'team1_runs','team1_wickets','team1_overs',
    'team2_runs','team2_wickets','team2_overs'
];

public function match()
{
    return $this->belongsTo(MatchFixture::class);
}
}
