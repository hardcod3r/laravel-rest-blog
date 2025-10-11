<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Support\Facades\Hash;

it('registers user and returns token (201)', function() {
    $this->postJson('/api/auth/register', [
        'name' => 'Alice',
        'email' => 'alice@example.test',
        'password' => 'password12345',
    ])->assertCreated()
        ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);
});

it('logs in user and returns token (200)', function() {
    $u = UserModel::factory()->create([
        'email' => 'bob@example.test',
        'password' => Hash::make('secret12345'),
    ]);

    $this->postJson('/api/auth/login', [
        'email' => $u->email,
        'password' => 'secret12345',
    ])->assertOk()
        ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);
});
