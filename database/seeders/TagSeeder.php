<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Tag;
use App\Models\Post;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = ["Laravel", "PHP", "Backend", "API", "Tutorial"];
        
        foreach ($tags as $name) {
            Tag::create(["name" => $name, "slug" => Str::slug($name)]);
        }

        Post::all()->each(function ($post) {
            $post->tags()->sync(Tag::inRandomOrder()->limit(3)->pluck("id"));
        });
    }
}
