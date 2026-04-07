<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product')->insert([
            [
                'name' => 'iPhone 14',
                'details' => 'A new generation of iPhone',
                'price' => 999.99,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
            'name' => 'Macbook Pro',
            'details' => 'A new generation of Macbook',
            'price' => 1999.99,
            'category_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Iphone 13',
            'details' => 'A new generation of Iphone',
            'price' => 799.99,
            'category_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Macbook Air',
            'details' => 'A new generation of Macbook', 
            'price' => 1299.99,
            'category_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Iphone 12',
            'details' => 'A new generation of Iphone',
            'price' => 699.99,
            'category_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Macbook Pro M1',
            'details' => 'A new generation of Macbook',
            'price' => 1499.99,
            'category_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Iphone 11',
            'details' => 'A new generation of Iphone',
            'price' => 599.99,
            'category_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Macbook Pro M2',
            'details' => 'A new generation of Macbook',
            'price' => 1699.99,
            'category_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Iphone 10',
            'details' => 'A new generation of Iphone',
            'price' => 499.99,
            'category_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Macbook Pro M3',
            'details' => 'A new generation of Macbook',
            'price' => 1899.99,
            'category_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        ]);
    }
}
