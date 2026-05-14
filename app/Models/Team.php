<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    //
    protected $fillable = ['name','logo','tournament_id'];

    // ✅ Relationship
    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }
}
