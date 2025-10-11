<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Laravel\Sanctum\Sanctum;

it('rejects unauthenticated store/update/delete', function() {
    $author = UserModel::factory()->create();
    $p = PostModel::factory()->create(['author_id' => $author->id]);

    $this->postJson('/api/posts', [])->assertUnauthorized();
    $this->putJson("/api/posts/{$p->id}", [])->assertUnauthorized();
    $this->deleteJson("/api/posts/{$p->id}")->assertUnauthorized();
});

it('returns 404 for missing post on update/delete', function() {
    $u = UserModel::factory()->create();
    Sanctum::actingAs($u);

    $missing = '00000000-0000-0000-0000-000000000000';

    $this->putJson("/api/posts/{$missing}", ['title' => 'x'])->assertNotFound();
    $this->deleteJson("/api/posts/{$missing}")->assertNotFound();
});

it('returns 403 when not the author', function() {
    $author = UserModel::factory()->create();
    $other = UserModel::factory()->create();
    $p = PostModel::factory()->create(['author_id' => $author->id]);

    Sanctum::actingAs($other);

    $this->putJson("/api/posts/{$p->id}", ['title' => 'no'])->assertForbidden();
    $this->deleteJson("/api/posts/{$p->id}")->assertForbidden();
});
