<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $shops =[
            [
                'name' => 'book',
                'slug' => 'book',
                'order'=>1,
                'children' => [
                    [
                        'name' => 'comic book',
                        'slug' => 'comic book',
                        'order'=>2,
                        'children' => [
                            [
                                'name' => 'Manway Comic Book',
                                'slug' => 'Manway Comic Book',
                                'order'=>3,
                            ],
                            [
                                'name' => 'Luxury comic book',
                                'slug' => 'Luxury comic book',
                                'order'=>4,
                            ],
                            [
                                'name' => 'Action comic book',
                                'slug' => 'Action comic book',
                                'order'=>5,
                            ],
                        ],
                    ],
                    [
                        'name' => 'textbook',
                        'slug' => 'textbook',
                        'order'=>1,
                        'children' => [
                            [
                                'name' => 'commercial',
                                'slug' => 'commercial',
                                'order'=>2,
                            ],
                            [
                                'name' => 'finance',
                                'slug' => 'finance',
                                'order'=>3,
                            ],
                            [
                                'name' => 'Computer Science',
                                'slug' => 'Computer Science',
                                'order'=>4,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'electrical',
                'order'=>1,
                'slug' => 'electrical',
                'children' => [
                    [
                        'name' => 'TV',
                        'slug' => 'TV',
                        'order'=>2,
                        'children' => [
                            [
                                'name' => 'monitor',
                                'slug' => 'monitor',
                                'order'=>3,
                            ],
                            [
                                'name' => 'Blu-ray',
                                'slug' => 'Blu-ray',
                                'order'=>3,
                            ],
                        ],
                    ],
                    [
                        'name' => 'phone',
                        'slug' => 'phone',
                        'order'=>1,
                        'children' => [
                            [
                                'name' => 'Huawei',
                                'slug' => 'Huawei',
                                'order'=>3,
                            ],
                            [
                                'name' => 'iPhone',
                                'slug' => 'iPhone',
                                'order'=>3,
                            ],
                            [
                                'name' => 'samsung',
                                'slug' => 'samsung',
                                'order'=>3,
                            ],
                        ],
                    ],
                ],
                ]
        ];

        foreach($shops as $shop)
        {
            Category::create($shop);
        }
    }
}
