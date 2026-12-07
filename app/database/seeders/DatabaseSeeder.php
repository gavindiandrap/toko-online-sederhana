<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@toko.test'],
            [
                'name' => 'Admin Toko',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Melati No. 10, Tangerang Selatan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@toko.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'phone' => '081298765432',
                'address' => 'Jl. Kenanga No. 24, Pamulang',
            ]
        );

        $categoriesData = ['Aksesoris Meja', 'Pakaian Harian', 'Perlengkapan Minum', 'Gaya Hidup'];
        $categories = [];

        foreach ($categoriesData as $catName) {
            $categories[$catName] = Category::updateOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName]
            );
        }

        $products = [
            [
                'category' => 'Aksesoris Meja',
                'name' => 'Desk Mat Felt Abu Minimalis',
                'description' => 'Alas meja berbahan felt lembut yang nyaman untuk mouse dan keyboard.',
                'price' => 85000,
                'stock' => 20,
            ],
            [
                'category' => 'Aksesoris Meja',
                'name' => 'Stand HP Aluminium Lipat',
                'description' => 'Dudukan ponsel ringkas dengan sudut kemiringan yang bisa diatur.',
                'price' => 65000,
                'stock' => 15,
            ],
            [
                'category' => 'Pakaian Harian',
                'name' => 'Kaos Polos Cotton Combed 24s',
                'description' => 'Kaos potongan reguler yang adem, lembut, dan mudah dipadupadankan.',
                'price' => 95000,
                'stock' => 30,
            ],
            [
                'category' => 'Perlengkapan Minum',
                'name' => 'Tumbler Stainless 500ml',
                'description' => 'Botol minum insulasi ganda untuk menjaga suhu minuman lebih lama.',
                'price' => 120000,
                'stock' => 18,
            ],
            [
                'category' => 'Gaya Hidup',
                'name' => 'Tote Bag Kanvas Tebal',
                'description' => 'Tas jinjing kanvas kuat dengan kompartemen dalam untuk kebutuhan harian.',
                'price' => 75000,
                'stock' => 25,
            ],
            [
                'category' => 'Gaya Hidup',
                'name' => 'Notebook Hardcover A5',
                'description' => 'Buku catatan harian berjilid rapi dengan kertas halus bebas tembus.',
                'price' => 45000,
                'stock' => 40,
            ],
        ];

        foreach ($products as $item) {
            $cat = $categories[$item['category']];
            Product::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'category_id' => $cat->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}