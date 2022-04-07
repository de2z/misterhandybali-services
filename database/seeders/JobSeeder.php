<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Service;
use Carbon\Carbon;
use Faker\Generator;
use Illuminate\Container\Container;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobSeeder extends Seeder
{
  /**
     * The current Faker instance.
     *
     * @var \Faker\Generator
     */
    protected $faker;

    /**
     * Create a new seeder instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->faker = $this->withFaker();
    }

    /**
     * Get a new Faker instance.
     *
     * @return \Faker\Generator
     */
    protected function withFaker()
    {
        return Container::getInstance()->make(Generator::class);
    }
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {

        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('job_service')->truncate();
        DB::table('transactions')->truncate();
        DB::table('jobs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        Job::factory()->count(100)->create()->each(function($job) {
            $job->services()->attach(Service::inRandomOrder()->take(rand(2,4))->pluck('id'));
            $status = rand(1,6);

            for( $i = 1; $i <= $status; $i ++ ) {
              $job->timelines()->attach($i);
            }

            $job->transaction()->create([
                'transaction_date' => Carbon::parse($job->created_at)->addDays(rand(5, 10)),
                'job_code' => $job->code,
                'amount' => rand(500000 , 4000000),
                'payment_proof' => $this->faker->url,
            ]);
        });
    }
}
