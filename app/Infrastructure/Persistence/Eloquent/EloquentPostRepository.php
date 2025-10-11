<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Posts\Entities\Post as DomainPost;
use App\Domain\Posts\Repositories\PostRepositoryInterface;
use App\Domain\Posts\ValueObjects\Slug;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use Illuminate\Support\Carbon;

final class EloquentPostRepository implements PostRepositoryInterface
{
    public function findById(string $id): ?DomainPost
    {
        $m = PostModel::query()->find($id);

        return $m ? $this->toDomain($m) : null;
    }

    public function save(DomainPost $post): DomainPost
    {
        $m = $post->id ? PostModel::query()->findOrFail($post->id) : new PostModel();
        $m->author_id = $post->authorId;
        $m->category_id = $post->categoryId;
        $m->title = $post->title;
        $m->content = $post->content;
        $m->slug = (string) $post->slug; // unique/updates handled by observer
        $m->save();

        return $this->toDomain($m);
    }

    public function delete(string $postId): void
    {
        PostModel::query()->whereKey($postId)->delete();
    }

    private function toDomain(PostModel $m): DomainPost
    {
        /** @var Carbon|null $cAt */
        $cAt = $m->created_at;
        /** @var Carbon|null $uAt */
        $uAt = $m->updated_at;

        return new DomainPost(
            id: (string) $m->id,
            authorId: (string) $m->author_id,
            categoryId: $m->category_id ? (string) $m->category_id : null,
            title: (string) $m->title,
            content: (string) $m->content,
            slug: Slug::fromString((string) $m->slug),
            createdAt: $cAt?->toDateTimeImmutable(),
            updatedAt: $uAt?->toDateTimeImmutable(),
        );
    }
}
