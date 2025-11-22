<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'image_path', 'category'
    ];

    protected $appends = ['average_rating', 'total_reviews', 'rating_distribution'];

    // Relations
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Computed attributes
    protected function averageRating(): Attribute
    {
        return Attribute::get(fn() => round($this->reviews()->where('status','approved')->avg('rating') ?? 0, 2));
    }

    protected function totalReviews(): Attribute
    {
        return Attribute::get(fn() => $this->reviews()->where('status','approved')->count());
    }

    protected function ratingDistribution(): Attribute
    {
        return Attribute::get(function () {
            $counts = $this->reviews()
                ->where('status','approved')
                ->selectRaw('rating, COUNT(*) as cnt')
                ->groupBy('rating')
                ->pluck('cnt','rating')
                ->toArray();

            $dist = [];
            for ($i = 1; $i <= 5; $i++) $dist[$i] = $counts[$i] ?? 0;
            return $dist;
        });
    }
}
