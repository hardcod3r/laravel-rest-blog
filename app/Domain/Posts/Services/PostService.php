<?php

declare(strict_types=1);

namespace App\Domain\Posts\Services;

use App\Domain\Posts\Entities\Post;
use App\Domain\Posts\Repositories\PostRepositoryInterface;
use App\Domain\Posts\ValueObjects\Slug;

final class PostService
{
    public function __construct(private PostRepositoryInterface $posts) {}

    public function create(string $authorId, ?string $categoryId, string $title, string $content): Post
    {
        $post = new Post(
            id: null,
            authorId: $authorId,
            categoryId: $categoryId,
            title: $title,
            content: $content,
            slug: Slug::fromTitle($title), // unique/updates handled by observer
        );

        return $this->posts->save($post);
    }

    public function update(Post $post, ?string $categoryId, ?string $title, ?string $content): Post
    {
        if ($categoryId !== null) {
            $post->categoryId = $categoryId;
        }

        if ($title !== null) {
            $post->title = $title;
        }

        if ($content !== null) {
            $post->content = $content;
        }

        return $this->posts->save($post);
    }

    public function delete(string $postId): void
    {
        // FK cascade deletes tags relations
        $this->posts->delete($postId);
    }
}
