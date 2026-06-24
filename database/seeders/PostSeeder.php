<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Tag;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::factory()->published()->count(70)->create();
        Post::factory()->draft()->count(20)->create();
        Post::factory()->published()->count(10)->create([
            'views_count' => rand(10000, 50000),
        ]);
        Post::all()->each(function ($post) {
            $tagIds = Tag::inRandomOrder()->limit(rand(1, 4))->pluck("id");
            $post->tags()->sync($tagIds);
        });
    }
}
