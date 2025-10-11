<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Application\DTOs\RegisterData;
use App\Application\Security\Contracts\TokenIssuerInterface;
use App\Domain\Users\Services\AuthService;
use LogicException;

use function is_string;

final class RegisterUserAction
{
    public function __construct(
        private AuthService $auth,
        private TokenIssuerInterface $tokens,
    ) {}

    /** @return array{user: array{id: non-empty-string, name: string, email: string}, token: non-empty-string} */
    public function execute(RegisterData $data): array
    {
        $user = $this->auth->register($data->name, $data->email, $data->password);

        $userId = $user->id ?? null;

        if (! is_string($userId) || $userId === '') {
            throw new LogicException('Registered user must have a non-empty string id.');
        }
        /** @var non-empty-string $userId */
        $token = $this->tokens->createTokenForUserId($userId);

        if ($token === '') {
            throw new LogicException('Token issuer returned empty token.');
        }
        /** @var non-empty-string $token */

        return [
            'user' => [
                'id' => $userId,
                'name' => (string) $user->name,
                'email' => (string) $user->email,
            ],
            'token' => $token,
        ];
    }
}
