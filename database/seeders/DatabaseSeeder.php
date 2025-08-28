<?php

namespace Database\Seeders;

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
        // Create 10 users and give each user 2 posts
        \App\Models\User::factory(10)->create()->each(function ($user) {
            \App\Models\Post::factory(2)->create([
                'user_id' => $user->id,
            ]);
        });

        // Create a test user with posts
        $testUser = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \App\Models\Post::factory(3)->create([
            'user_id' => $testUser->id,
        ]);
    }
}
