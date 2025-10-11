<?php

declare(strict_types=1);

namespace App\Application\DTOs;

use InvalidArgumentException;

use function is_string;

final class RegisterData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {}

    /**
     * @phpstan-param array{
     *   name?: mixed,
     *   email?: mixed,
     *   password?: mixed
     * } $in
     */
    public static function fromArray(array $in): self
    {
        if (! isset($in['name'], $in['email'], $in['password'])) {
            throw new InvalidArgumentException('name, email, password required');
        }

        if (! is_string($in['name']) || $in['name'] === ''
            || ! is_string($in['email']) || $in['email'] === ''
            || ! is_string($in['password']) || $in['password'] === '') {
            throw new InvalidArgumentException('Invalid input types');
        }

        return new self($in['name'], $in['email'], $in['password']);
    }
}
