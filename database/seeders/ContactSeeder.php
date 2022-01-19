<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('contacts')->insert($this->dataseeder());
    }

    public function dataseeder() {
        return [
            [
                'type' => 'phone',
                'contact' => '+62 822-9929-001',
                'contactable_type' => Customer::class,
                'contactable_id' => 1,
            ],
            [
                'type' => 'phone',
                'contact' => '+62 821-9921-120',
                'contactable_type' => Vendor::class,
                'contactable_id' => 1,
            ]
        ];
    }
}
