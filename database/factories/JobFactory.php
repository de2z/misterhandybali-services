<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Job::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        $created_at = $this->faker->dateTimeBetween('-3 month' , 'now');

        return [
            'code' => $this->faker->uuid,
            'description' => $this->faker->sentence,
            'customer_id' => Customer::inRandomOrder()->first()->id,
            'location' => json_encode([ 'coordinates' => [$this->faker->latitude,$this->faker->longitude], 'name' => $this->faker->sentence() ]),
            'created_at' => $created_at,
            'updated_at' => $created_at
        ];
    }
}
