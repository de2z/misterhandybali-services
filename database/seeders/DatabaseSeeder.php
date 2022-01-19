<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            StatusSeeder::class,
            PaymentMethodSeeder::class,
            ServiceSeeder::class,
            CustomerSeeder::class,
            VendorSeeder::class,
            ContactSeeder::class,
        ]);
    }
}
