<?php

declare(strict_types=1);

namespace App\Application\DTOs;

use InvalidArgumentException;

use function is_string;

final class LoginData
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}

    /**
     * @phpstan-param array{
     *   email?: mixed,
     *   password?: mixed
     * } $in
     */
    public static function fromArray(array $in): self
    {
        if (! isset($in['email'], $in['password'])) {
            throw new InvalidArgumentException('email and password required');
        }

        if (! is_string($in['email']) || $in['email'] === ''
            || ! is_string($in['password']) || $in['password'] === '') {
            throw new InvalidArgumentException('Invalid input types');
        }

        return new self($in['email'], $in['password']);
    }
}
