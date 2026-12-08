<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Kategori;
use App\Models\Product;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            ProductSeeder::class,
            AdminSeeder::class,
            MahasiswaSeeder::class,
        ]);
        // Kategori::factory(5)->create();   
        // Produk::factory(10)->create();   

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}