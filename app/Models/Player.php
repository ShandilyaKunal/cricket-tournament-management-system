<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    //
    protected $fillable = [
        'team_id',
        'name',
        'image',
        'description',
        'age',
        'role',
        'aadhaar_number',
        'mobile_number'
    ];

    public function team()
    {
        return $this->belongsTo(Franchise::class);
    }
}
