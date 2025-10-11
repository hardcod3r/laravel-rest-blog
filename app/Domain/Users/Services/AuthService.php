<?php

declare(strict_types=1);

namespace App\Domain\Users\Services;

use App\Domain\Users\Entities\User;
use App\Domain\Users\Repositories\UserRepositoryInterface;
use RuntimeException;

final class AuthService
{
    public function __construct(private UserRepositoryInterface $users) {}

    public function register(string $name, string $email, string $password): User
    {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $user = new User(null, $name, $email, password_hash($password, PASSWORD_BCRYPT));

        return $this->users->save($user);
    }

    public function login(string $email, string $password): User
    {
        $user = $this->users->findByEmail($email);

        if (! $user || ! $user->verifyPassword($password)) {
            throw new RuntimeException('Invalid credentials');
        }

        return $user;
    }
}
