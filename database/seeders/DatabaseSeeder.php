<?php

namespace Database\Seeders;

use App\Models\Basket;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Product::factory(100)->hasCategories(2)->hasCourses(2)->hasRatings(2)->hasCreators(2)->hasPublisher(2)->hasImages(2)->hasTags(2)->hasPackage(2)->hasComments(2)->create();
        Order::factory(10)->hasTransfers(10)->hastaxes(10)->create();
        Basket::factory(10)->hasOrder(3)->create();
        User::factory(10)->create();
    }
}
