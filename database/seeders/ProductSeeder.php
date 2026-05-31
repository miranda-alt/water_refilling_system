<?php
namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Seeder;
class ProductSeeder extends Seeder {
    public function run(): void {
        Product::create(['name' => '5-Gallon', 'price' => 50, 'stock' => 100, 'description' => 'Standard 5-gallon water container']);
        Product::create(['name' => '20-Gallon', 'price' => 180, 'stock' => 50, 'description' => 'Large 20-gallon water container']);
    }
}