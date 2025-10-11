<?php

declare(strict_types=1);

namespace App\Application\Notifications\Contracts;

interface CommentNotifierInterface
{
    public function notifyPostAuthor(string $postId, string $commentId): void;
}
