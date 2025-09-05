<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition()
    {
        $start = $this->faker->dateTimeBetween('+1 days', '+30 days');
        $end = (clone $start)->modify('+3 hours');
        return [
            'name' => $this->faker->sentence(3),
            'location' => $this->faker->city,
            'start_time' => $start,
            'end_time' => $end,
            'max_capacity' => $this->faker->numberBetween(5,200),
        ];
    }
}
