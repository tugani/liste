<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'parent_id', 'criteria'];

    protected $casts = [
        'criteria' => 'array', // Veriyi otomatik diziye çevir
    ];

    // Bir kategorinin üst kategorisi olabilir (Örn: Sushi'nin üstü Uzak Doğu)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Bir kategorinin alt kategorileri olabilir
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function venues()
    {
        return $this->hasMany(Venue::class);
    }

    
}