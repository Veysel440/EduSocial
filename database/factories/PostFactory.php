<?php

namespace Database\Factories;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => PostType::Note,
            'content' => fake()->paragraph(),
        ];
    }

    public function question(): static
    {
        return $this->state(['type' => PostType::Question]);
    }
}
