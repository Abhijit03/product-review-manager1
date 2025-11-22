<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Review;
use App\Models\Product;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition()
    {
        return [
            'product_id' => Product::factory(),
            'author_name' => $this->faker->name(),
            'author_email' => $this->faker->safeEmail(),
            'rating' => $this->faker->numberBetween(1,5),
            'title' => $this->faker->sentence(6),
            'body' => $this->faker->paragraph(),
            'status' => 'approved',
            'is_spam' => false
        ];
    }
}
