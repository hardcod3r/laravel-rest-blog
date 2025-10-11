<?php

declare(strict_types=1);

namespace App\Domain\Posts\Repositories;

use App\Domain\Posts\Entities\Comment;

interface CommentRepositoryInterface
{
    public function findById(string $id): ?Comment;

    /** @return Comment[] */
    public function listByUser(string $userId, int $limit = 50): array;

    /** @return Comment[] */
    public function listByPost(string $postId, int $limit = 100): array;

    public function save(Comment $comment): Comment;

    public function deleteByPost(string $postId): void;
}
