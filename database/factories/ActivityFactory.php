<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'description' => fake()->optional()->sentence(),
            'type' => fake()->randomElement(['presenca', 'leitura', 'tarefa']),
            'activity_date' => fake()->date(),
            'points' => fake()->numberBetween(1, 50),
            'created_by' => User::factory()->admin(),
        ];
    }
}
