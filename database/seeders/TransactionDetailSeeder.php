<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionDetailSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     * 
     * Note: This seeder is not needed as TransactionSeeder creates transaction details.
     * It's included for completeness in case you want to add more transaction details separately.
     */
    public function run(): void
    {
        // Transaction details are created by TransactionSeeder
    }
}
