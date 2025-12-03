<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'venue_id', 'rating', 'content', 'images', 'detailed_ratings']; // güncellendi

    protected $casts = [
        'images' => 'array',
        'detailed_ratings' => 'array', // JSON'ı dizi olarak oku
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}