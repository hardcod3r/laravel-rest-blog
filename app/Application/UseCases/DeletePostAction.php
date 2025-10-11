<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Posts\Repositories\PostRepositoryInterface;
use App\Domain\Posts\Services\PostService;
use Illuminate\Auth\Access\AuthorizationException;

final class DeletePostAction
{
    public function __construct(
        private PostRepositoryInterface $posts,
        private PostService $service
    ) {}

    public function execute(string $authUserId, string $postId): void
    {
        $post = $this->posts->findById($postId);

        if (! $post) {
            abort(404);
        }

        if ($post->authorId !== $authUserId) {
            throw new AuthorizationException();
        }

        $this->service->delete($postId); // διαγράφει και comments
    }
}
