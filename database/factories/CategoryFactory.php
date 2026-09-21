<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            '_lft' => $this->faker->randomDigit(1 , 10),
            '_rgt' => $this->faker->randomDigit(10 , 20),
            'name' => $this->faker->name(),
            'slug' => $this->faker->name(),
            'order' => $this->faker->randomDigit(1 , 5)
        ];
    }
}
