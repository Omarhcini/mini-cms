<?php

use App\Models\Post;
use App\Models\Tag;

it('lists tags with published post counts', function () {
    $tag = Tag::factory()->create();
    $published = Post::factory()->published()->create();
    $draft = Post::factory()->create(['is_published' => false]);
    $published->tags()->attach($tag);
    $draft->tags()->attach($tag);

    $this->getJson('/api/tags')
        ->assertOk()
        ->assertJsonStructure([
            'data' => ['*' => ['id', 'name', 'slug', 'posts_count']],
        ])
        ->assertJsonPath('data.0.posts_count', 1);
});

it('filters published posts by tag slug', function () {
    $tag = Tag::factory()->create();
    $matching = Post::factory()->published()->create(['title' => 'Article avec le tag']);
    $other = Post::factory()->published()->create(['title' => 'Article sans le tag']);
    $matching->tags()->attach($tag);

    $this->getJson('/api/posts?tag='.$tag->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $matching->id)
        ->assertJsonMissing(['title' => $other->title]);
});

it('returns 404 for an unknown tag', function () {
    $this->getJson('/api/tags/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
