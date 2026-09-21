<?php

namespace Database\Factories;

use App\Enums\StatusBannerEnum;
use App\Enums\TypeBannerEnum;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

class BannerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Banner::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'image'=> $this->faker->imageUrl(),
            'priority'=> $this->faker->randomNumber(1),
            'status'=> StatusBannerEnum::ACTIVE()->value,
            'type'=> TypeBannerEnum::LINK()->value,
            'page'=> 'category_specific',
            'href'=> $this->faker->url,
        ];
    }
}
