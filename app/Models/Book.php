<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'genre',
        'description',
        'price',
        'image',
        'published_at',
        'isbn',
        'publisher',
        'stock',
    ];

    // Relasi ke tabel reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Fungsi hitung rata-rata rating
    public function averageRating(): float
    {
        return (float) ($this->reviews()->avg('rating') ?? 0);
    }
}
