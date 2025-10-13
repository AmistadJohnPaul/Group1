<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TShirt;

class TShirtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TShirt::insert([
            [
                'name' => 'Classic White Tee',
                'description' => 'A simple and comfortable white t-shirt perfect for everyday wear.',
                'price' => 499.00,
                'image' => 'uploads/tshirts/white_tee.jpg',
                'size' => 'M',
                'color' => 'White',
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Black Streetwear Tee',
                'description' => 'Stylish black t-shirt with premium cotton material.',
                'price' => 599.00,
                'image' => 'uploads/tshirts/black_tee.jpg',
                'size' => 'L',
                'color' => 'Black',
                'stock' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Graphic Logo Tee',
                'description' => 'Trendy t-shirt with printed logo design — great for casual looks.',
                'price' => 699.00,
                'image' => 'uploads/tshirts/logo_tee.jpg',
                'size' => 'M',
                'color' => 'Gray',
                'stock' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vintage Oversized Tee',
                'description' => 'Loose fit vintage tee with washed color design.',
                'price' => 799.00,
                'image' => 'uploads/tshirts/vintage_tee.jpg',
                'size' => 'XL',
                'color' => 'Beige',
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sporty Blue Tee',
                'description' => 'Breathable athletic t-shirt designed for comfort and performance.',
                'price' => 549.00,
                'image' => 'uploads/tshirts/sporty_blue_tee.jpg',
                'size' => 'L',
                'color' => 'Blue',
                'stock' => 35,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
