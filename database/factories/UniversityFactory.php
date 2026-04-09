<?php

namespace Database\Factories;

use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;

class UniversityFactory extends Factory
{
    protected $model = University::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' University',
            'country' => $this->faker->country(),
            'ranking' => $this->faker->numberBetween(1, 1000),
            'programs' => 'Computer Science, Engineering, Arts',
            'tuition_fee' => $this->faker->numberBetween(10000, 50000),
            'website' => $this->faker->url(),
        ];
    }
}
