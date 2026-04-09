<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use Faker\Factory as Faker;

class CustomerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $customers = [
            [
                'name' => 'PT. Makmur Jaya',
                'email' => 'info@makmurjaya.com',
                'phone' => '021-12345678',
                'address' => 'Jl. Merdeka No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '12000',
                'credit_limit' => 50000000.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'CV. Rizki Utama',
                'email' => 'sales@rizkiutama.co.id',
                'phone' => '022-87654321',
                'address' => 'Jl. Sudirman No. 456',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40123',
                'credit_limit' => 30000000.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Toko Elektronik ABC',
                'email' => null,
                'phone' => '031-5555555',
                'address' => 'Jl. Ahmad Yani No. 789',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60000',
                'credit_limit' => 20000000.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Random retail customers
        for ($i = 0; $i < 10; $i++) {
            Customer::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->phoneNumber(),
                'address' => $faker->address(),
                'city' => $faker->city(),
                'province' => $faker->state(),
                'postal_code' => $faker->postcode(),
                'credit_limit' => 0.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'retail',
                'is_active' => true,
            ]);
        }
    }
}
