<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Laravel\Sanctum\Sanctum;

it('auto-generates unique slugs', function() {
    Sanctum::actingAs(UserModel::factory()->create());

    $this->postJson('/api/posts', ['title' => 'Same Title', 'content' => 'A'])->assertCreated();
    $this->postJson('/api/posts', ['title' => 'Same Title', 'content' => 'B'])->assertCreated();

    $slugs = collect($this->getJson('/api/posts')->json('data'))->pluck('slug');
    expect($slugs->contains('same-title'))->toBeTrue();
    expect($slugs->contains('same-title-2'))->toBeTrue();
});
