<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password'),
        ]);

        // Create categories
        $categories = [
            'Makanan',
            'Minuman',
            'Snack',
            'Alat Tulis',
            'Kebutuhan Rumah',
        ];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // Create products
        $products = [
            ['category_id' => 1, 'name' => 'Nasi Goreng', 'sku' => 'MKN-001', 'price' => 15000, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Mie Goreng', 'sku' => 'MKN-002', 'price' => 13000, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Ayam Goreng', 'sku' => 'MKN-003', 'price' => 20000, 'stock' => 30],
            ['category_id' => 1, 'name' => 'Nasi Uduk', 'sku' => 'MKN-004', 'price' => 12000, 'stock' => 40],
            ['category_id' => 1, 'name' => 'Bakso', 'sku' => 'MKN-005', 'price' => 15000, 'stock' => 35],
            ['category_id' => 2, 'name' => 'Es Teh Manis', 'sku' => 'MNM-001', 'price' => 5000, 'stock' => 100],
            ['category_id' => 2, 'name' => 'Es Jeruk', 'sku' => 'MNM-002', 'price' => 7000, 'stock' => 80],
            ['category_id' => 2, 'name' => 'Kopi Hitam', 'sku' => 'MNM-003', 'price' => 8000, 'stock' => 60],
            ['category_id' => 2, 'name' => 'Jus Alpukat', 'sku' => 'MNM-004', 'price' => 12000, 'stock' => 40],
            ['category_id' => 2, 'name' => 'Air Mineral', 'sku' => 'MNM-005', 'price' => 4000, 'stock' => 200],
            ['category_id' => 3, 'name' => 'Keripik Singkong', 'sku' => 'SNK-001', 'price' => 10000, 'stock' => 50],
            ['category_id' => 3, 'name' => 'Cokelat Bar', 'sku' => 'SNK-002', 'price' => 15000, 'stock' => 40],
            ['category_id' => 3, 'name' => 'Biskuit', 'sku' => 'SNK-003', 'price' => 8000, 'stock' => 60],
            ['category_id' => 3, 'name' => 'Kacang Goreng', 'sku' => 'SNK-004', 'price' => 6000, 'stock' => 70],
            ['category_id' => 4, 'name' => 'Pulpen', 'sku' => 'ATK-001', 'price' => 3000, 'stock' => 100],
            ['category_id' => 4, 'name' => 'Buku Tulis', 'sku' => 'ATK-002', 'price' => 5000, 'stock' => 80],
            ['category_id' => 4, 'name' => 'Pensil 2B', 'sku' => 'ATK-003', 'price' => 2500, 'stock' => 120],
            ['category_id' => 5, 'name' => 'Sabun Cuci', 'sku' => 'RMH-001', 'price' => 12000, 'stock' => 30],
            ['category_id' => 5, 'name' => 'Tisu Wajah', 'sku' => 'RMH-002', 'price' => 8000, 'stock' => 50],
            ['category_id' => 5, 'name' => 'Sapu Ijuk', 'sku' => 'RMH-003', 'price' => 25000, 'stock' => 15],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
