<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Application\Security\Contracts\TokenIssuerInterface;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

final class SanctumTokenIssuer implements TokenIssuerInterface
{
    public function createTokenForUserId(string $userId, string $name = 'auth'): string
    {
        $user = UserModel::query()->findOrFail($userId);

        return $user->createToken($name)->plainTextToken;
    }
}
