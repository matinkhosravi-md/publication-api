<?php

namespace Database\Factories;

use App\Models\Creator;
use App\Models\Product;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $productType = ['video','book','podcast','e-book','article'];
        $discountType = ['amount' , 'percent'];

        return [
            'user_id'=> User::factory()->create()->id,
            'publisher_id'=> Publisher::factory()->create()->id,
            'creator_id'=> Creator::factory()->create()->id,
            'price'=> $this->faker->randomDigitNotZero(),
            'title'=> $this->faker->title(),
            'description'=> $this->faker->text(),
            'type'=> $productType[rand(0,4)],
            'views'=> $this->faker->randomNumber(3),
            'like'=> $this->faker->randomNumber(3),
            'dislike'=> $this->faker->randomNumber(3),
            'discount_type'=> $discountType[rand(0,1)],
            'status'=> 'enable',
        ];
    }
}
