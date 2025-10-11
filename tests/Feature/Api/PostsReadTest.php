<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Testing\Fluent\AssertableJson;

it('lists posts', function() {
    $user = UserModel::factory()->create();
    PostModel::factory()->count(3)->create(['author_id' => $user->id]);

    $this->getJson('/api/posts')
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json) => $json->has('data', 3)
                ->has(
                    'data.0',
                    fn (AssertableJson $j) => $j->hasAll(['id', 'title', 'slug', 'content', 'author', 'created_at', 'updated_at'])
                        ->has('author', fn (AssertableJson $a) => $a->hasAll(['id', 'name', 'email']))
                        ->whereType('category', ['array', 'null']) // ένωση τύπων σωστά
                        ->whereType('tags', 'array')
                        ->etc(),
                )
                ->hasAll(['links', 'meta']),
        );
});

it('shows post by id and slug', function() {
    $user = UserModel::factory()->create();
    $post = PostModel::factory()->create(['author_id' => $user->id]);

    $this->getJson("/api/posts/{$post->id}/{$post->slug}")
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $json) => $json->has(
                'data',
                fn (AssertableJson $d) => $d->hasAll(['id', 'title', 'slug', 'content', 'author', 'created_at', 'updated_at'])
                    ->has('author', fn (AssertableJson $a) => $a->hasAll(['id', 'name', 'email']))
                    ->whereType('category', ['array', 'null']) // το detail μπορεί να είναι null
                    ->whereType('tags', 'array')
                    ->etc(),
            ),
        );
});
