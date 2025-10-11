<?php

declare(strict_types=1);

namespace App\Domain\Users\Entities;

final class User
{
    public function __construct(
        public readonly ?string $id,
        public string $name,
        public string $email,
        public string $password,
    ) {}

    public function rename(string $newName): void
    {
        $this->name = $newName;
    }

    public function changeEmail(string $newEmail): void
    {
        $this->email = $newEmail;
    }

    public function verifyPassword(string $plain): bool
    {
        return password_verify($plain, $this->password);
    }
}
