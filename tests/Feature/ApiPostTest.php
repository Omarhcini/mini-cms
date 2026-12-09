<?php

use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('lists published posts as paginated JSON resources', function () {
    Post::factory()->published()->count(2)->create();
    Post::factory()->create(['is_published' => false]);

    $this->getJson('/api/posts?per_page=2')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure(['data', 'links', 'meta'])
        ->assertJsonMissing(['role'])
        ->assertJsonMissing(['user_id']);
});

it('shows a published post and hides body in the list', function () {
    $post = Post::factory()->published()->create(['body' => 'Contenu complet de l’article publié.']);

    $this->getJson('/api/posts')
        ->assertOk()
        ->assertJsonMissingPath('data.0.body');

    $this->getJson("/api/posts/{$post->id}")
        ->assertOk()
        ->assertJsonPath('data.body', 'Contenu complet de l’article publié.')
        ->assertJsonStructure(['data' => ['tags', 'author', 'category']]);
});

it('returns 404 for an unknown post', function () {
    $this->getJson('/api/posts/999999')->assertNotFound();
});

it('forbids a draft to a guest', function () {
    $post = Post::factory()->create(['is_published' => false]);

    $this->getJson("/api/posts/{$post->id}")->assertForbidden();
});

it('allows an admin to view any draft through the API', function () {
    $post = Post::factory()->create([
        'user_id' => User::factory()->create()->id,
        'is_published' => false,
    ]);

    $this->actingAs(User::factory()->admin()->create())
        ->getJson("/api/posts/{$post->id}")
        ->assertOk();
});

it('validates per_page', function () {
    $this->getJson('/api/posts?per_page=500')
        ->assertUnprocessable()
        ->assertJsonValidationErrors('per_page');
});
