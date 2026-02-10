<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $invoices = [
            ['number' => 'INV0000-1', 'customer_id' => '1', 'date' => '2026-01-10', 'due_date' => '2026-01-15', 'sub_total' => '450'],
            ['number' => 'INV0000-2', 'customer_id' => '2', 'date' => '2026-01-11', 'due_date' => '2026-01-15', 'sub_total' => '850'],
        ];

        $customers = [
            ['name' => 'Customer 1'],
            ['name' => 'Customer 2'],
            ['name' => 'Customer 3'],
            ['name' => 'Customer 4'],
            ['name' => 'Customer 5'],
        ];

        $products = [
            ['name' => 'Product 1'],
            ['name' => 'Product 2'],
            ['name' => 'Product 3'],
            ['name' => 'Product 4'],
            ['name' => 'Product 5'],
        ];

        Invoice::factory()->createMany($invoices);
        Customer::factory()->createMany($customers);
        Product::factory()->createMany($products);
    }
}
