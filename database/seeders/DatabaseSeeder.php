<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::create(['name' => 'Test Author', 'email' => 'author@example.com', 'password' => 'password']);
        $reader = User::create(['name' => 'Test Reader', 'email' => 'reader@example.com', 'password' => 'password']);

        $categories = collect(['Technology', 'Business', 'Lifestyle'])->map(
            fn ($name) => Category::create(['name' => $name, 'slug' => Str::slug($name)])
        );

        foreach (range(1, 14) as $i) {
            $published = $i <= 12;

            $post = $author->posts()->create([
                'category_id' => $categories->random()->id,
                'title' => "Sample Post $i",
                'slug' => "sample-post-$i",
                'body' => "This is the body of sample post $i.",
                'status' => $published ? 'published' : 'draft',
                'published_at' => $published ? now()->subDays($i) : null,
            ]);

            $comment = $post->comments()->make(['body' => 'Nice post!']);
            $comment->user()->associate($reader);
            $comment->save();
        }
    }
}