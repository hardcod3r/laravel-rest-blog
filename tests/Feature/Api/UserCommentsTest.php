<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Testing\Fluent\AssertableJson;

it('lists comments by user (paginated)', function() {
    $u = UserModel::factory()->create();
    $p = PostModel::factory()->create(['author_id' => $u->id]);
    CommentModel::factory()->count(2)->create(['user_id' => $u->id, 'post_id' => $p->id]);

    $this->getJson("/api/users/{$u->id}/comments")
        ->assertOk()
        ->assertJson(
            fn (AssertableJson $j) => $j->hasAll(['data', 'links', 'meta'])
                ->where('meta.total', 2)
                ->has(
                    'data.0',
                    fn (AssertableJson $d) => $d->hasAll(['id', 'body'])
                        ->has(
                            'post',
                            fn (AssertableJson $p) => $p->hasAll(['id', 'title', 'slug'])->etc(),
                        )->etc(), // επιτρέπει post_id, user_id, timestamps
                ),
        );
});
