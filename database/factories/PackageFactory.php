<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Package::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id'=> User::factory()->create()->id,
            'price'=> $this->faker->randomDigitNotZero(),
            'title'=> $this->faker->title(),
            'description'=> $this->faker->text(),
            'views'=> $this->faker->randomNumber(3),
            'like'=> $this->faker->randomNumber(3),
            'dislike'=> $this->faker->randomNumber(3),
            'discount_type'=> 'amount',
        ];
    }
}
