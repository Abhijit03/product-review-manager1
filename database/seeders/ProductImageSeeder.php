<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductImageSeeder extends Seeder
{
    public function run()
    {
        $storagePath = storage_path('app/public/products');
        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $source = base_path('public/assets/images/placeholder-rect.png');
        $dest = $storagePath . DIRECTORY_SEPARATOR . 'sample.png';
        if (file_exists($source) && !file_exists($dest)) {
            copy($source, $dest);
        }

        Product::create([
            'name' => 'Seeded Sample Product',
            'slug' => Str::slug('Seeded Sample Product'),
            'description' => 'This is a seeded product with an image for verification.',
            'price' => 99.99,
            'image_path' => 'products/sample.png',
            'category' => 'seeded',
        ]);
    }
}
