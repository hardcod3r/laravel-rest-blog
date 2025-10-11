<?php

declare(strict_types=1);

namespace App\Application\Security\Contracts;

interface TokenIssuerInterface
{
    public function createTokenForUserId(string $userId, string $name = 'auth'): string;
}
