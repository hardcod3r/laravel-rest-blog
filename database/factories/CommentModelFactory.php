<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Infrastructure\Persistence\Eloquent\Models\CommentModel>
 */
class CommentModelFactory extends Factory
{
    protected $model = CommentModel::class;

    public function definition(): array
    {
        return [
            'post_id' => null, // seeder
            'user_id' => null, // seeder
            'body' => fake()->sentences(2, true),
        ];
    }
}
