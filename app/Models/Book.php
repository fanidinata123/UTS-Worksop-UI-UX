<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'genre', 'price', 'original_price',
        'description', 'cover_color', 'cover_image',
        'rating', 'sold', 'stock', 'is_active'
    ];

    // Cover buku dari Open Library berdasarkan judul
    private static array $coverMap = [
        'Laskar Pelangi'          => 'https://covers.openlibrary.org/b/id/8739161-L.jpg',
        'Bumi Manusia'            => 'https://covers.openlibrary.org/b/id/10519865-L.jpg',
        'Atomic Habits'           => 'https://covers.openlibrary.org/b/id/10527458-L.jpg',
        'Tentang Kamu'            => 'https://covers.openlibrary.org/b/id/12006020-L.jpg',
        'Filosofi Teras'          => 'https://images-na.ssl-images-amazon.com/images/I/71xRP6i30aL.jpg',
        'Senja di Jakarta'        => 'https://covers.openlibrary.org/b/id/8081028-L.jpg',
        'Rich Dad Poor Dad'       => 'https://covers.openlibrary.org/b/id/9270830-L.jpg',
        'Perahu Kertas'           => 'https://covers.openlibrary.org/b/id/8090449-L.jpg',
        'The Alchemist'           => 'https://covers.openlibrary.org/b/id/8479960-L.jpg',
        'Dilan 1990'              => 'https://covers.openlibrary.org/b/id/10367367-L.jpg',
        'Sapiens'                 => 'https://covers.openlibrary.org/b/id/8575708-L.jpg',
        'Negeri 5 Menara'         => 'https://covers.openlibrary.org/b/id/8079478-L.jpg',
        'Laut Bercerita'          => 'https://images-na.ssl-images-amazon.com/images/I/71ymKF3RINL.jpg',
        'The Psychology of Money' => 'https://covers.openlibrary.org/b/id/10367206-L.jpg',
        'Pulang'                  => 'https://images-na.ssl-images-amazon.com/images/I/71JGrSfJHIL.jpg',
        'Ikigai'                  => 'https://covers.openlibrary.org/b/id/10007770-L.jpg',
        'Gadis Kretek'            => 'https://images-na.ssl-images-amazon.com/images/I/81x4e5modeL.jpg',
        'Zero to One'             => 'https://covers.openlibrary.org/b/id/7998375-L.jpg',
        'Cantik itu Luka'         => 'https://images-na.ssl-images-amazon.com/images/I/71q26sYIMfL.jpg',
        'Mindset'                 => 'https://covers.openlibrary.org/b/id/8176691-L.jpg',
    ];

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return self::$coverMap[$this->title]
            ?? 'https://covers.openlibrary.org/b/title/' . urlencode($this->title) . '-L.jpg';
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getDiscountAttribute(): int
    {
        if (!$this->original_price) return 0;
        return round((1 - $this->price / $this->original_price) * 100);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}