<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    //
    protected $fillable = [
    'name',
    'location',
    'start_date',
    'end_date',
    'format',
    'max_teams',
];
public function teams()
    {
        return $this->hasMany(Team::class);
    }

public function matches() {
    return $this->hasMany(MatchFixture::class);
}
}
