<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Users\Entities\User as DomainUser;
use App\Domain\Users\Repositories\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(string $id): ?DomainUser
    {
        $m = UserModel::query()->find($id);

        return $m ? $this->toDomain($m) : null;
    }

    public function findByEmail(string $email): ?DomainUser
    {
        $m = UserModel::query()->where('email', $email)->first();

        return $m ? $this->toDomain($m) : null;
    }

    public function save(DomainUser $user): DomainUser
    {
        $m = $user->id
            ? UserModel::query()->findOrFail($user->id)
            : new UserModel();

        $m->name = $user->name;
        $m->email = $user->email;
        $m->password = $user->password; // ήδη hashed
        $m->save();

        return $this->toDomain($m);
    }

    private function toDomain(UserModel $m): DomainUser
    {
        return new DomainUser(
            id: (string) $m->id,
            name: (string) $m->name,
            email: (string) $m->email,
            password: (string) $m->password,
        );
    }
}
