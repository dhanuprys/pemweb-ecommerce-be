<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Laptop Gaming ROG',
                'slug' => Str::slug('Laptop Gaming ROG'),
                'description' => 'Laptop gaming high performance dengan RTX 4060',
                'category_id' => 1,  // Elektronik
                'price' => 25000000,
                'img' => 'products/laptop.jpg',
                'stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'slug' => Str::slug('iPhone 15 Pro Max'),
                'description' => 'Smartphone flagship Apple dengan chip A17 Pro dan kamera 48MP',
                'category_id' => 1,  // Elektronik
                'price' => 19999000,
                'img' => 'products/iphone.jpg',
                'stock' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'slug' => Str::slug('Sony WH-1000XM5'),
                'description' => 'Headphone wireless dengan noise cancelling terbaik',
                'category_id' => 1,  // Elektronik
                'price' => 4999000,
                'img' => 'products/headphone.jpg',
                'stock' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kemeja Batik Pria Premium',
                'slug' => Str::slug('Kemeja Batik Pria Premium'),
                'description' => 'Kemeja batik modern dengan bahan katun premium',
                'category_id' => 2,  // Fashion
                'price' => 350000,
                'img' => 'products/batik.jpg',
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sepatu Sneakers Nike Air Max',
                'slug' => Str::slug('Sepatu Sneakers Nike Air Max'),
                'description' => 'Sepatu sneakers casual dengan desain modern dan nyaman',
                'category_id' => 2,  // Fashion
                'price' => 1499000,
                'img' => 'products/sneakers.jpg',
                'stock' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tas Ransel Bodypack',
                'slug' => Str::slug('Tas Ransel Bodypack'),
                'description' => 'Tas ransel multifungsi dengan compartment laptop',
                'category_id' => 2,  // Fashion
                'price' => 450000,
                'img' => 'products/backpack.jpg',
                'stock' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kopi Arabica Gayo 500gr',
                'slug' => Str::slug('Kopi Arabica Gayo 500gr'),
                'description' => 'Kopi arabica premium dari dataran tinggi Gayo',
                'category_id' => 3,  // Makanan & Minuman
                'price' => 125000,
                'img' => 'products/coffee.jpg',
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cokelat Silverqueen Collection',
                'slug' => Str::slug('Cokelat Silverqueen Collection'),
                'description' => 'Paket cokelat premium dengan berbagai varian rasa',
                'category_id' => 3,  // Makanan & Minuman
                'price' => 89000,
                'img' => 'products/chocolate.jpg',
                'stock' => 75,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Raket Badminton Yonex Astrox 99',
                'slug' => Str::slug('Raket Badminton Yonex Astrox 99'),
                'description' => 'Raket badminton profesional untuk smash maksimal',
                'category_id' => 4,  // Olahraga
                'price' => 2750000,
                'img' => 'products/racket.jpg',
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sepeda MTB Polygon Xtrada 5',
                'slug' => Str::slug('Sepeda MTB Polygon Xtrada 5'),
                'description' => 'Sepeda gunung dengan frame alloy dan suspensi 27.5 inch',
                'category_id' => 4,  // Olahraga
                'price' => 5500000,
                'img' => 'products/bicycle.jpg',
                'stock' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
