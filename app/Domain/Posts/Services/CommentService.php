<?php

declare(strict_types=1);

namespace App\Domain\Posts\Services;

use App\Application\Notifications\Contracts\CommentNotifierInterface;
use App\Domain\Posts\Entities\Comment;
use App\Domain\Posts\Repositories\CommentRepositoryInterface;
use LogicException;

final class CommentService
{
    public function __construct(
        private CommentRepositoryInterface $comments,
        private CommentNotifierInterface $notifier
    ) {}

    public function create(string $postId, string $userId, string $body): Comment
    {
        $comment = new Comment(null, $postId, $userId, $body);
        $saved = $this->comments->save($comment);

        $commentId = $saved->id ?? throw new LogicException('Persisted comment has null id');

        $this->notifier->notifyPostAuthor($postId, $commentId);

        return $saved;
    }
}
