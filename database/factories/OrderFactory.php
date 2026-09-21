<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\Order;
use App\Models\Tax;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'transfer_id' => Transfer::factory(),
            'tax_id' => Tax::factory(),
            'address_id' => Address::factory(),
            'full_price' => $this->faker->randomDigitNotZero(),
        ];
    }
}
