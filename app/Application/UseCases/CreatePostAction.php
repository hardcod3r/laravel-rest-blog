<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Posts\Services\PostService;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;

final class CreatePostAction
{
    public function __construct(private PostService $service) {}

    public function execute(string $authorId, ?string $categoryId, string $title, string $content): PostModel
    {
        $post = $this->service->create($authorId, $categoryId, $title, $content);

        /** @var PostModel $m */
        $m = PostModel::with(['author', 'tags', 'category'])->findOrFail($post->id);

        return $m;
    }
}
