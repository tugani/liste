<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['user_id', 'venue_id'];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
}
