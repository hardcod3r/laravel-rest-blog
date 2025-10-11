<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Laravel\Sanctum\Sanctum;

it('creates post (201)', function() {
    $user = UserModel::factory()->create();
    Sanctum::actingAs($user, ['*']);

    $this->postJson('/api/posts', [
        'title' => 'Hello',
        'content' => 'Body',
        'category_id' => null,
    ])->assertCreated()
        ->assertJsonPath('data.title', 'Hello');
});

it('updates post (200)', function() {
    $user = UserModel::factory()->create();
    Sanctum::actingAs($user, ['*']);
    $p = PostModel::factory()->create(['author_id' => $user->id]);

    $this->putJson("/api/posts/{$p->id}", ['title' => 'Edited'])
        ->assertOk()
        ->assertJsonPath('data.title', 'Edited');
});

it('deletes post (204)', function() {
    $user = UserModel::factory()->create();
    Sanctum::actingAs($user, ['*']);
    $p = PostModel::factory()->create(['author_id' => $user->id]);

    $this->deleteJson("/api/posts/{$p->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('posts', ['id' => $p->id]);
});
