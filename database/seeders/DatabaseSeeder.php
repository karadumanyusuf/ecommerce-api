<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // Normal User
        User::create([
            'name' => 'Yusuf',
            'email' => 'user@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
        ]);

        // Categories
        $electronics = Category::create([
            'name' => 'Elektronik',
            'description' => 'Elektronik ürünler',
        ]);

        $fashion = Category::create([
            'name' => 'Moda',
            'description' => 'Moda ürünleri',
        ]);

        $books = Category::create([
            'name' => 'Kitap',
            'description' => 'Kitaplar',
        ]);

        // Electronics
        Product::create([
            'category_id' => $electronics->id,
            'name' => 'iPhone 15',
            'description' => 'Apple telefon',
            'price' => 50000,
            'stock' => 20,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'MacBook Air',
            'description' => 'Apple laptop',
            'price' => 65000,
            'stock' => 15,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'AirPods Pro',
            'description' => 'Kablosuz kulaklık',
            'price' => 9000,
            'stock' => 40,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'Samsung S24',
            'description' => 'Samsung telefon',
            'price' => 42000,
            'stock' => 18,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'name' => 'Logitech Mouse',
            'description' => 'Kablosuz mouse',
            'price' => 1500,
            'stock' => 100,
        ]);

        // Fashion
        Product::create([
            'category_id' => $fashion->id,
            'name' => 'Nike Air Max',
            'description' => 'Spor ayakkabı',
            'price' => 6500,
            'stock' => 25,
        ]);

        Product::create([
            'category_id' => $fashion->id,
            'name' => 'Levis Jean',
            'description' => 'Kot pantolon',
            'price' => 2200,
            'stock' => 50,
        ]);

        Product::create([
            'category_id' => $fashion->id,
            'name' => 'Puma T-Shirt',
            'description' => 'Tişört',
            'price' => 850,
            'stock' => 70,
        ]);

        Product::create([
            'category_id' => $fashion->id,
            'name' => 'Adidas Hoodie',
            'description' => 'Kapüşonlu sweatshirt',
            'price' => 2800,
            'stock' => 30,
        ]);

        Product::create([
            'category_id' => $fashion->id,
            'name' => 'Casio Watch',
            'description' => 'Kol saati',
            'price' => 1800,
            'stock' => 35,
        ]);

        // Books
        Product::create([
            'category_id' => $books->id,
            'name' => 'Clean Code',
            'description' => 'Robert C. Martin',
            'price' => 650,
            'stock' => 40,
        ]);

        Product::create([
            'category_id' => $books->id,
            'name' => 'Laravel Up & Running',
            'description' => 'Laravel kitabı',
            'price' => 950,
            'stock' => 20,
        ]);

        Product::create([
            'category_id' => $books->id,
            'name' => 'Design Patterns',
            'description' => 'Yazılım tasarım desenleri',
            'price' => 700,
            'stock' => 18,
        ]);

        Product::create([
            'category_id' => $books->id,
            'name' => 'Refactoring',
            'description' => 'Martin Fowler',
            'price' => 820,
            'stock' => 15,
        ]);

        Product::create([
            'category_id' => $books->id,
            'name' => 'The Pragmatic Programmer',
            'description' => 'Yazılım geliştirme',
            'price' => 780,
            'stock' => 25,
        ]);
    }
}
