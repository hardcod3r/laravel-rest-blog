<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Laravel\Sanctum\Sanctum;

it('validates post store input', function() {
    Sanctum::actingAs(UserModel::factory()->create());

    $this->postJson('/api/posts', [
        'title' => '',            // required string
        'content' => 123,         // must be string
        'category_id' => 'bad',   // must be uuid
    ])->assertStatus(422);
});

it('validates comment store body', function() {
    $u = UserModel::factory()->create();
    Sanctum::actingAs($u);

    $postId = PostModel::factory()->for($u, 'author')->create()->id; // author ok

    $this->postJson("/api/posts/{$postId}/comments", ['body' => null])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['body']);
});
