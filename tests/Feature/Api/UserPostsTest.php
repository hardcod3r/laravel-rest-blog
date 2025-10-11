<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

it('lists posts by user (paginated)', function() {
    $u1 = UserModel::factory()->create();
    $u2 = UserModel::factory()->create();
    $cat = CategoryModel::query()->create(['name' => 'General', 'slug' => 'general']);

    PostModel::factory()->count(2)->create(['author_id' => $u1->id, 'category_id' => $cat->id]);
    PostModel::factory()->create(['author_id' => $u2->id, 'category_id' => $cat->id]);

    $this->getJson("/api/users/{$u1->id}/posts?per_page=20")
        ->assertOk()
        ->assertJson(
            fn ($j) => $j->hasAll(['data', 'links', 'meta'])
                ->where('meta.total', 2)
                ->has(
                    'data.0',
                    fn ($d) => $d->hasAll(['id', 'title', 'slug', 'content'])
                        ->has('category')
                        ->has('tags')
                        ->etc(),
                ),
        );
});
