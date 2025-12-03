<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'image', 'is_active'];

    // Koleksiyonun içindeki mekanlar
    public function venues()
    {
        return $this->belongsToMany(Venue::class, 'collection_venue');
    }
}
