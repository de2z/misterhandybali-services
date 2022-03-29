<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('services')->insert($this->dataseeder());
    }

    public function dataseeder() {
        return [
            // 1
            [
                'service' => 'Service AC',
                'category_id' => null,
                'price_as_off' => null,
                'price' => null,
                'description' => null
            ],
            [
                'service' => 'Cleaning AC',
                'category_id' => 1,
                'price_as_off' => 'unit',
                'price' => 82000,
                'description' => null,
            ],
            [
                'service' => 'Tambah Freon AC',
                'category_id' => 1,
                'price_as_off' => 'unit',
                'price' => 50000,
                'description' => null,
            ],
            // 4
            [
                'service' => 'Sipil',
                'category_id' => null,
                'price_as_off' => null,
                'price' => null,
                'description' => null
            ],
            [
                'service' => 'Pasang Keramik Lantai',
                'category_id' => 4,
                'price_as_off' => 'm2',
                'price' => 72500,
                'description' => null
            ],
            [
                'service' => 'Pasang Keramik Dinding',
                'category_id' => 4,
                'price_as_off' => 'm2',
                'price' => 90000,
                'description' => null
            ],
            [
                'service' => 'Cat Dinding',
                'category_id' => 4,
                'price_as_off' => 'm2',
                'price' => 30000,
                'description' => null
            ],
            // 8
            [
                'service' => 'Plumbing',
                'category_id' => null,
                'price_as_off' => null,
                'price' => null,
                'description' => null
            ],
            [
                'service' => 'Pemipaaan',
                'category_id' => 8,
                'price_as_off' => 'meter',
                'price' => 24000,
                'description' => null
            ],
            [
                'service' => 'Pasang Bak Zink',
                'category_id' => 8,
                'price_as_off' => 'set',
                'price' => 350000,
                'description' => null
            ],
            // 11
            [
                'service' => 'Pasang CCTV',
                'category_id' => null,
                'price_as_off' => 'pcs',
                'price' => 220000,
                'description' => null
            ]
            
        ];
    }

}
