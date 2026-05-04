<?php

namespace Database\Factories;

use App\Models\Sprint;
use App\Models\SprintTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SprintTask>
 */
class SprintTaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sprint_id' => Sprint::factory(),
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'hours' => fake()->numberBetween(1, 21),
            'is_herdado' => false,
            'is_extra' => false,
        ];
    }
}
