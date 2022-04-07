<?php

namespace Database\Factories;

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
        return [
            'code' => $this->faker->uuid,
            'description' => $this->faker->paragraph,
            'customer_id' => 1,
            'location' => json_encode([ 'latitude' => $this->faker->latitude , 'longitude' => $this->faker->longitude ]),
            'created_at' => $this->faker->dateTimeBetween('-2 year' , 'now'),
        ];
    }
}
