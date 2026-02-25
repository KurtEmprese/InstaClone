<?php

namespace Database\Seeders;

use App\Models\Like;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Create users if user < 3
        $users = User::count() < 3
                    ? collect([
                        User::create([
                            'name' => 'Bob Builder',
                            'email' => 'bob@example.com',
                            'password' => bcrypt('password'),
                        ]),
                        User::create([
                            'name' => 'Benjamin Franklin',
                            'email' => 'benjamin@example.com',
                            'password' => bcrypt('password'),
                        ]),
                        User::create([
                            'name' => 'Marcus Aurelius',
                            'email' => 'marcus@example.com',
                            'password' => bcrypt('password'),
                        ]),
                    ])
                    : User::take(3)->get();

        // Sample post that will be randomly used
        $posts = [
            [
                'caption' => 'beautiful ✨',
                'image_path' => 'posts/sample1.jpg'
            ],
            [
                'caption' => 'Our lunch today! 😋',
                'image_path' => 'posts/sample2.jpg'
            ],
            [
                'caption' => '⛩🍙🍡',
                'image_path' => 'posts/sample3.jpg'
            ],
        ];

        foreach ($posts as $post) {
            $createdPost = $users->random()->posts()->create([
                'caption' => $post['caption'],
                'image_path' => $post['image_path'],
                'created_at' => now()->subMinutes(rand(5, 1440)),
            ]);

            $likeCount = rand(0, 10);

            if ($likeCount > 0) {
                $likingUsers = User::where('id', '!=', $createdPost->user_id)
                                   ->inRandomOrder()
                                   ->take($likeCount)
                                   ->get();

                foreach ($likingUsers as $likingUser) {
                    Like::create([
                        'user_id' => $likingUser->id,
                        'post_id' => $createdPost->id,
                        'created_at' => fake()->dateTimeBetween($createdPost->created_at, 'now'),
                    ]);
                }
            }
        }
    }
}