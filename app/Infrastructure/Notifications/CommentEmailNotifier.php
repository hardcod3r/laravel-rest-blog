<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifications;

use App\Application\Notifications\Contracts\CommentNotifierInterface;
use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;

final class CommentEmailNotifier implements CommentNotifierInterface
{
    public function notifyPostAuthor(string $postId, string $commentId): void
    {
        $post = PostModel::with('author')->find($postId);
        $comment = CommentModel::find($commentId);

        if (! $post || ! $comment || ! $post->author) {
            return;
        }

        $post->author->notify(new NewCommentNotification(
            postTitle: (string) $post->title,
            commentBody: (string) $comment->body,
            postUrl: url("/posts/{$post->id}/{$post->slug}"),
        ));
    }
}
