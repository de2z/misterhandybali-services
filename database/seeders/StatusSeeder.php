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
            
            // Status Vendors
            [
                'status' => 'register',
                'description' => 'Vendor registration to become part of company',
                'belongs_to' => 'vendors',
                'step' => 1,
            ],
            [
                'status' => 'active',
                'description' => 'Vendor is ready for works',
                'belongs_to' => 'vendors',
                'step' => 2,
            ],
            [
                'status' => 'deactive',
                'description' => 'Vendor is not active or deleted',
                'belongs_to' => 'vendors',
                'step' => 2,
            ],

            // Status Payments 
            [
                'status' => 'pending',
                'description' => 'Waiting for payment',
                'belongs_to' => 'payments',
                'step' => 1,
            ],
            [
                'status' => 'cancel',
                'description' => 'Payment is cancel',
                'belongs_to' => 'payments',
                'step' => 2,
            ],
            [
                'status' => 'success',
                'description' => 'Payment is successfully',
                'belongs_to' => 'payments',
                'step' => 2,
            ],
            [
                'status' => 'expired',
                'description' => 'Payment is past due',
                'belongs_to' => 'payments',
                'step' => 3,
            ],

            // Status Jobs
            [
                'status' => 'analysis',
                'description' => 'Job will be analayzed by admin',
                'belongs_to' => 'jobs',
                'step' => 1,
            ],
            [
                'status' => 'denied',
                'description' => 'Job is denied by admin',
                'belongs_to' => 'jobs',
                'step' => 2,
            ],
            [
                'status' => 'scheduling',
                'description' => 'Admin create schedule for the job',
                'belongs_to' => 'jobs',
                'step' => 2,
            ],
            [
                'status' => 'payment',
                'description' => 'Job in payment status',
                'belongs_to' => 'jobs',
                'step' => 3,
            ],
            [
                'status' => 'progress',
                'description' => 'Job in progress',
                'belongs_to' => 'jobs',
                'step' => 3,
            ],
            [
                'status' => 'done',
                'description' => 'Job is done',
                'belongs_to' => 'jobs',
                'step' => 4,
            ],

        ];    
    }
}
