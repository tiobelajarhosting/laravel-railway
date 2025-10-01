<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua kategori yang sudah disimpan
        $categories = DB::table('categories')->pluck('id', 'name');

        $menus = [
            [
                'name' => 'Nasi Goreng Spesial',
                'price' => 30000,
                'image' => 'nasi_goreng.jpg',
                'tag' => 'popular',
                'category_id' => $categories['Main Course'] ?? null,
            ],
            [
                'name' => 'French Fries',
                'price' => 15000,
                'image' => 'fries.jpg',
                'tag' => 'snack',
                'category_id' => $categories['Appetizer'] ?? null,
            ],
            [
                'name' => 'Es Teh Manis',
                'price' => 8000,
                'image' => 'esteh.jpg',
                'tag' => 'refreshing',
                'category_id' => $categories['Drinks'] ?? null,
            ],
            [
                'name' => 'Chocolate Cake',
                'price' => 25000,
                'image' => 'cake.jpg',
                'tag' => 'sweet',
                'category_id' => $categories['Dessert'] ?? null,
            ],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->insert([
                'name'        => $menu['name'],
                'price'       => $menu['price'],
                'image'       => $menu['image'],
                'tag'         => $menu['tag'],
                'category_id' => $menu['category_id'],
                'is_featured' => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
