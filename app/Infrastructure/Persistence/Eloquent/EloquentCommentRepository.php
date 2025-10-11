<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Posts\Entities\Comment as DomainComment;
use App\Domain\Posts\Repositories\CommentRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;

final class EloquentCommentRepository implements CommentRepositoryInterface
{
    public function findById(string $id): ?DomainComment
    {
        $m = CommentModel::query()->find($id);

        return $m ? $this->toDomain($m) : null;
    }

    /** @return list<DomainComment> */
    public function listByUser(string $userId, int $limit = 50): array
    {
        $arr = CommentModel::query()
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(fn (CommentModel $m): DomainComment => $this->toDomain($m))
            ->all();

        /** @var list<DomainComment> $out */
        $out = array_values($arr);

        return $out;
    }

    /** @return list<DomainComment> */
    public function listByPost(string $postId, int $limit = 100): array
    {
        $arr = CommentModel::query()
            ->where('post_id', $postId)
            ->orderBy('created_at')
            ->limit($limit)
            ->get()
            ->map(fn (CommentModel $m): DomainComment => $this->toDomain($m))
            ->all();

        /** @var list<DomainComment> $out */
        $out = array_values($arr);

        return $out;
    }

    public function save(DomainComment $c): DomainComment
    {
        $m = $c->id ? CommentModel::query()->findOrFail($c->id) : new CommentModel();
        $m->post_id = $c->postId;
        $m->user_id = $c->userId;
        $m->body = $c->body;
        $m->save();

        return $this->toDomain($m);
    }

    public function deleteByPost(string $postId): void
    {
        CommentModel::query()->where('post_id', $postId)->delete();
    }

    private function toDomain(CommentModel $m): DomainComment
    {
        return new DomainComment(
            id: (string) $m->id,
            postId: (string) $m->post_id,
            userId: (string) $m->user_id,
            body: (string) $m->body,
            createdAt: $m->created_at?->toDateTimeImmutable(),
        );
    }
}
