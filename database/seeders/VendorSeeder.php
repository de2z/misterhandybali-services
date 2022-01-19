<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('vendors')->insert(
            [
                'uuid' => '62cf78a4-98ac-4aef-9386-0a9e423e2c91',
                'name' => 'Vicotr W. Edward',
                'user_id' => 3,
                'address' => 'Denpasar'
            ]
        );
    }
}
