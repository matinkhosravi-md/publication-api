<?php

namespace Database\Factories;

use App\Enums\CommentStatusEnum;
use App\Models\Comment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'product_id'=> Product::factory()->create()->id,
            'user_id'=> User::factory()->create()->id,
            'message'=> $this->faker->text(50),
            'status'=> CommentStatusEnum::APPROVED()->value,
        ];
    }
}
