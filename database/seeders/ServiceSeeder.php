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
            [
                'service' => 'Service AC',
                'parent_id' => null,
                'price_as_off' => null,
                'price' => null,
                'description' => null
            ],
            [
                'service' => 'Installasi AC',
                'parent_id' => 1,
                'price_as_off' => 'unit',
                'price' => 60000,
                'description' => 'Installasi AC Rp. 60.000,- per unit'
            ],
            [
                'service' => 'Cuci AC',
                'parent_id' => 1,
                'price_as_off' => 'unit',
                'price' => 44000,
                'description' => 'Cuci AC Rp. 44.000,- per unit'
            ],
            [
                'service' => 'Listrik',
                'parent_id' => null,
                'price_as_off' => null,
                'price' => null,
                'description' => null
            ],
            [
                'service' => 'Konselting Listrik',
                'parent_id' => 4,
                'price_as_off' => 'meter',
                'price' => 15000,
                'description' => 'Konselting Listrik Rp. 15.000,- per meter'
            ],
            [
                'service' => 'Instalasi Listrik',
                'parent_id' => 4,
                'price_as_off' => 'meter',
                'price' => 20000,
                'description' => 'Instalasi AC Rp. 20.000,- per meter'
            ],
            [
                'service' => 'Las & Besi',
                'parent_id' => null,
                'price_as_off' => null,
                'price' => null,
                'description' => null
            ],
            [
                'service' => 'Las Pagar',
                'parent_id' => 7,
                'price_as_off' => 'meter-persegi',
                'price' => 15000,
                'description' => 'Las Pagar Rp. 15.000,- per meter-persegi'
            ],
            [
                'service' => 'Las Besi',
                'parent_id' => 7,
                'price_as_off' => 'meter',
                'price' => 10000,
                'description' => 'Las Besi Rp. 10.000,- per meter'
            ],
            
        ];
    }

}
