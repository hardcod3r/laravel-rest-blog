<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\TagModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

it('filters posts by author, category slug, and tags', function() {
    $u = UserModel::factory()->create();

    $catTech = CategoryModel::query()->create(['name' => 'Tech', 'slug' => 'tech']);
    $catLife = CategoryModel::query()->create(['name' => 'Life', 'slug' => 'life']); // noise cat

    $tagPhp = TagModel::query()->firstOrCreate(['slug' => 'php'], ['name' => 'php', 'slug' => 'php']);
    $tagDdd = TagModel::query()->firstOrCreate(['slug' => 'ddd'], ['name' => 'ddd', 'slug' => 'ddd']);

    // matches: author=u, category=tech, tag=php
    $p1 = PostModel::factory()->create(['author_id' => $u->id, 'category_id' => $catTech->id]);
    $p1->tags()->syncWithoutDetaching([$tagPhp->id]);

    // same author+category but different tag → must be excluded
    $p2 = PostModel::factory()->create(['author_id' => $u->id, 'category_id' => $catTech->id]);
    $p2->tags()->syncWithoutDetaching([$tagDdd->id]);

    // noise: different author and category
    $noiseAuthor = UserModel::factory()->create();
    PostModel::factory()->create([
        'author_id' => $noiseAuthor->id,
        'category_id' => $catLife->id,
    ]);
    $this->getJson("/api/posts?author_id={$u->id}&category_slugs=tech&tags=php")
        ->assertOk()
        ->assertJson(
            fn ($j) => $j->hasAll(['data', 'links', 'meta'])
                ->where('meta.total', 1)
                ->has('data', 1)
                ->where('data.0.id', (string) $p1->id),
        );
});
