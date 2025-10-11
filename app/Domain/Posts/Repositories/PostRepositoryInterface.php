<?php

declare(strict_types=1);

namespace App\Domain\Posts\Repositories;

use App\Domain\Posts\Entities\Post;

interface PostRepositoryInterface
{
    public function findById(string $id): ?Post;

    public function save(Post $post): Post;

    public function delete(string $postId): void;
}
