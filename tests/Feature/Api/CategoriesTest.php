<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;

it('lists categories with children', function() {
    $root = CategoryModel::query()->create(['name' => 'Tech', 'slug' => 'tech']);
    CategoryModel::query()->create(['name' => 'PHP', 'slug' => 'php', 'parent_id' => $root->id]);

    $res = $this->getJson('/api/categories')->assertOk();

    $data = $res->json('data');
    expect($data)->toBeArray();
    expect(count($data))->toBe(2);                    // IF we don't filter root categories

    $names = array_column($data, 'name');
    expect($names)->toContain('Tech');
    expect($names)->toContain('PHP');

    // Βρες τη root "Tech" και έλεγξε το child
    $tech = collect($data)->firstWhere('name', 'Tech');
    expect($tech)->not->toBeNull();
    expect($tech['children'])->toHaveCount(1);
    expect(data_get($tech, 'children.0.name'))->toBe('PHP');
});
