<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('statuses')->insert($this->dataseeder());
    }

    public function dataseeder() {
        return [
            
            // Status Jobs
            [
                'status' => 'analysis',
                'description' => 'Job will be analayzed by admin',
            ],
            [
                'status' => 'denied',
                'description' => 'Job is denied by admin',
            ],
            [
                'status' => 'scheduling',
                'description' => 'Admin create schedule for the job',
            ],
            [
                'status' => 'payment',
                'description' => 'Job in payment status',
            ],
            [
                'status' => 'progress',
                'description' => 'Job in progress',
            ],
            [
                'status' => 'done',
                'description' => 'Job is done',
            ],
            [
              'status' => 'verification',
              'description' => 'Job is proses is done',
          ],

        ];    
    }
}
