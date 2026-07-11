<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FolderFactory extends Factory
{
    public function definition(): array
    {
        return [

            'user_id' => User::factory(),

            'name' => fake()->unique()->word(),

            'description' => fake()->sentence(),

            'slug' => fake()->unique()->slug(),

            'parent_id' => null,
        ];
    }
}
