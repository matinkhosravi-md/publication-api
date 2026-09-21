<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommentSeeder extends Seeder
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
                'product_id' =>1,
                'user_id' =>User::query()->inRandomOrder()->first()->id,
                'status'=>'approved',
                'message'=>Str::random(128),
                'children' => [
                    [
                        'product_id' =>1,
                        'user_id' =>User::query()->inRandomOrder()->first()->id,
                        'status'=>'approved',
                        'message'=>Str::random(128),
                        'children' => [
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::random(128),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::random(128),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::random(128),
                            ],
                        ],
                    ],
                    [
                        'product_id' =>1,
                        'user_id' =>User::query()->inRandomOrder()->first()->id,
                        'status'=>'approved',
                        'message'=>Str::random(128),
                        'children' => [
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::random(128),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::random(128),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::random(128),
                            ],
                        ],
                    ],
                ],
            ],
            [
                'product_id' =>1,
                'user_id' =>User::query()->inRandomOrder()->first()->id,
                'status'=>'approved',
                'message'=>Str::slug('comment'),
                'children' => [
                    [
                        'product_id' =>1,
                        'user_id' =>User::query()->inRandomOrder()->first()->id,
                        'status'=>'approved',
                        'message'=>Str::random(128),
                        'children' => [
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::slug('comment','-','en'),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::slug('comment','-','en'),
                            ],
                        ],
                    ],
                    [
                        'product_id' =>1,
                        'user_id' =>User::query()->inRandomOrder()->first()->id,
                        'status'=>'approved',
                        'message'=>Str::slug('comment','-','en'),
                        'children' => [
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::slug('comment','-','en'),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::slug('comment','-','en'),
                            ],
                            [
                                'product_id' =>1,
                                'user_id' =>User::query()->inRandomOrder()->first()->id,
                                'status'=>'approved',
                                'message'=>Str::slug('comment','-','en'),
                            ],
                        ],
                    ],
                ],
            ]
        ];

        foreach($shops as $shop)
        {
            Comment::create($shop);
        }
    }
}
