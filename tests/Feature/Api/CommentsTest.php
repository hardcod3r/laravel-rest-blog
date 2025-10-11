<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Laravel\Sanctum\Sanctum;

it('adds comment to post (201)', function() {
    $user = UserModel::factory()->create();
    $post = PostModel::factory()->create(['author_id' => $user->id]);
    Sanctum::actingAs($user, ['*']);

    $this->postJson("/api/posts/{$post->id}/comments", [
        'body' => 'Nice post',
    ])->assertCreated()
        ->assertJsonStructure(['id', 'body', 'user' => ['id', 'name'], 'post' => ['id', 'title', 'slug']]);
});
