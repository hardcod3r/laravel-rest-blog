<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Posts\Services\CommentService;
use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;

final class CreateCommentAction
{
    public function __construct(private CommentService $service) {}

    /** @return CommentModel */
    public function execute(string $postId, string $userId, string $body)
    {
        $c = $this->service->create($postId, $userId, $body);

        return CommentModel::query()->with(['user:id,name,email', 'post:id,title,slug'])->findOrFail($c->id);
    }
}
