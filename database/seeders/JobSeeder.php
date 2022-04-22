<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Service;
use Carbon\Carbon;
use Faker\Generator;
use Illuminate\Container\Container;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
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
        DB::table('job_status')->truncate();
        DB::table('transactions')->truncate();
        DB::table('jobs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        Job::factory()->count(50)->create()->each(function($job) {
            $job->services()->attach(
                Service::whereNotIn('id' , [1,4,8])->inRandomOrder()->take(rand(2,3)
            )->pluck('id'));
            $status = rand(1,7);
            
            $data_service_with_times = collect($job->services)->map(function($val) { return [ 'id' => $val->id, 'time' => rand(1,2), 'price' => $val->price ]; });
            
            for( $i = 1; $i <= $status; $i ++ ) {
                
                if( $status === 2 && $i === 2 ) {
                    $created_timelines = Carbon::parse($job->created_at)->addMinute(2);
                    $job->timelines()->attach([2 => ['created_at' =>  $created_timelines, 'updated_at' => $created_timelines]]);
                    $job->where('code' , $job->code)->update(['denied_description' => 'Pekerjaan Terbatalkan !']);
                }

                else if( $status === 4 && $i === 4 ){
                    $created_timelines = Carbon::parse($job->created_at)->addMinute(4);
                    
                    $description = json_encode(
                        [Arr::pluck($data_service_with_times, 'id' , 'time')]
                    );
                    $job->timelines()->attach([4 => 
                        [
                            'created_at' =>  $created_timelines, 
                            'updated_at' => $created_timelines , 
                            'description' => $description,
                        ]
                    ]);
                }else if ( $status === 6 && $i === 6 ) {
                    $created_timelines = Carbon::parse($job->created_at)->addMinute(6);
                    $description = json_encode(
                        [Arr::pluck($data_service_with_times, 'id' , 'time')]
                    );
                    $job->timelines()->attach([6 => 
                    [
                        'created_at' =>  $created_timelines, 
                        'updated_at' => $created_timelines , 
                        'description' => $description,
                    ]
                    ]);
                    $job->transaction()->create([
                        'transaction_date' => Carbon::parse($job->created_at)->addDays(rand(5, 10)),
                        'job_code' => $job->code,
                        'amount' => $data_service_with_times->reduce(function($a , $b){ return  $a + ($b['price'] * $b['time']); } , 0),
                        'payment_proof' => $this->faker->url,
                        'description' => $description
                    ]);
                }
                else if ( in_array($i , [1,3,5,7]) ) {
                    $created_timelines = Carbon::parse($job->created_at)->addMinute($i);
                    $job->timelines()->attach([$i => ['created_at' =>  $created_timelines, 'updated_at' => $created_timelines]]);
                }
            }

            
        });
    }
}
