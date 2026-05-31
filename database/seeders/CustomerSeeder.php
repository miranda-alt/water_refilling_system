<?php
namespace Database\Seeders;
use App\Models\Customer;
use Illuminate\Database\Seeder;
class CustomerSeeder extends Seeder {
    public function run(): void {
        Customer::create(['name' => 'Juan Dela Cruz', 'phone' => '09171234567', 'address' => 'Blk 1 Lot 2, Brgy. Sampaloc', 'balance' => 500]);
        Customer::create(['name' => 'Maria Santos', 'phone' => '09182345678', 'address' => '123 Rizal St., Quezon City', 'balance' => 250]);
    }
}