<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customers')->insert(
            [
                'uuid' => '07b1c375-60ac-4434-a212-0d19be3154f2',
                'name' => 'Jhon Doe',
                'user_id' => 2,
                'address' => 'Denpasar'
            ]
        );
    }
}
