<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory()->count(100)->create();
        Post::factory()->count(120)->make()->each(function ($post) use ($users) {
        $post->user_id = $users->random()->id;
        $post->save();
});
}
}