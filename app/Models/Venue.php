<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'user_id', 'name', 'slug', 'description', 
        'address', 'phone', 'images',
        'latitude', 'longitude', 'website', 'email', 'price_level', 
        'amenities', 'working_hours'
    ];

    // JSON verisini Array olarak kullanmamızı sağlar
    protected $casts = [
        'images' => 'array',
        'amenities' => 'array',      // JSON -> Dizi
        'working_hours' => 'array',  // JSON -> Dizi
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}