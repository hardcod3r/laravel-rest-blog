<?php

declare(strict_types=1);

namespace App\Infrastructure\Queries;

use App\Application\Queries\Contracts\PostReadModelInterface;
use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final class EloquentPostReadModel implements PostReadModelInterface
{
    /**
     * @return LengthAwarePaginator<int, PostModel>
     */
    public function paginate(
        int $page,
        int $perPage,
        ?string $authorId = null,
        array $tagSlugs = [],
        array $categoryIds = [],
        array $categorySlugs = [],
    ): LengthAwarePaginator {
        $q = PostModel::query()
            ->with(['author:id,name,email', 'tags:id,name,slug', 'category:id,name,slug'])
            ->orderByDesc('created_at');

        if ($authorId) {
            $q->where('author_id', $authorId);
        }

        if ($tagSlugs) {
            $q->whereHas('tags', function(Builder $b) use ($tagSlugs) {
                $b->whereIn('slug', $tagSlugs);
            });
        }

        if ($categoryIds) {
            $q->whereIn('category_id', $categoryIds);
        }

        if ($categorySlugs) {
            $ids = CategoryModel::query()->whereIn('slug', $categorySlugs)->pluck('id')->all();

            if ($ids) {
                $q->whereIn('category_id', $ids);
            }
        }

        return $q->paginate(perPage: $perPage, page: $page);
    }
}
