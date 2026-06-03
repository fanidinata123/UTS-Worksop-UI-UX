<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title', 'category', 'excerpt', 'content',
        'cover_color', 'cover_image', 'author', 'is_published'
    ];

    // Foto artikel dari Unsplash (gratis, no API key)
    private static array $coverMap = [
        '10 Novel Indonesia Terbaik yang Wajib Kamu Baca'         => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=800&q=80',
        'Tips Memilih Buku Self-Help yang Benar-Benar Berguna'    => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=800&q=80',
        'Mengenal Genre Sastra Indonesia Modern'                  => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800&q=80',
        'Review: Atomic Habits — Buku yang Mengubah Rutinitas'    => 'https://images.unsplash.com/photo-1506784365847-bbad939e9335?w=800&q=80',
        'Kenapa Membaca Buku Fisik Lebih Baik dari E-book?'       => 'https://images.unsplash.com/photo-1474932430478-367dbb6832c1?w=800&q=80',
        'Daftar Buku Finansial untuk Mahasiswa'                   => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=800&q=80',
        'Pramoedya Ananta Toer: Penulis yang Mengubah Sastra Asia'=> 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=800&q=80',
        '5 Cara Membangun Kebiasaan Membaca Setiap Hari'          => 'https://images.unsplash.com/photo-1519791883288-dc8bd696e667?w=800&q=80',
    ];

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        // Fallback by category if title not found
        $categoryFallback = [
            'Rekomendasi' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=800&q=80',
            'Tips'        => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=800&q=80',
            'Edukasi'     => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800&q=80',
            'Review'      => 'https://images.unsplash.com/photo-1506784365847-bbad939e9335?w=800&q=80',
            'Opini'       => 'https://images.unsplash.com/photo-1474932430478-367dbb6832c1?w=800&q=80',
        ];
        return self::$coverMap[$this->title]
            ?? $categoryFallback[$this->category]
            ?? 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=800&q=80';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}