<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Product::truncate();
        Product::create([
            'name' => 'Unstitched Lawn 3 Piece',
            'description' => 'Premium unstitched lawn 3 piece suit with chiffon dupatta.',
            'price' => 3490,
            'image' => null,
        ]);
        Product::create([
            'name' => 'Stitched Kurti',
            'description' => 'Ready-to-wear stitched kurti with elegant embroidery.',
            'price' => 2490,
            'image' => null,
        ]);
        Product::create([
            'name' => 'Hoodie',
            'description' => 'Warm and stylish hoodie.',
            'price' => 2990,
            'image' => null,
        ]);
    }
}
