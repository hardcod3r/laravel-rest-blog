<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Posts\Repositories\PostRepositoryInterface;
use App\Domain\Posts\Services\PostService;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use Illuminate\Auth\Access\AuthorizationException;

final class UpdatePostAction
{
    public function __construct(
        private PostRepositoryInterface $posts,
        private PostService $service
    ) {}

    /** @return PostModel */
    public function execute(string $authUserId, string $postId, ?string $categoryId, ?string $title, ?string $content)
    {
        $post = $this->posts->findById($postId);

        if (! $post) {
            abort(404);
        }

        if ($post->authorId !== $authUserId) {
            throw new AuthorizationException();
        }

        $saved = $this->service->update($post, $categoryId, $title, $content);

        return PostModel::with(['author', 'tags', 'category'])->findOrFail($saved->id);
    }
}
