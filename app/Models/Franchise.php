<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Franchise extends Model
{
    //
    protected $fillable = [
        'name',
        'logo',
        'email',
        'password'
    ];

    protected $hidden = [
        'password'
    ];
    public function players()
{
    return $this->hasMany(Player::class,'team_id');
}
}
