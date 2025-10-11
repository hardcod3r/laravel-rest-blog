<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Application\Queries\Contracts\PostReadModelInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListPostsAction
{
    public function __construct(private PostReadModelInterface $readModel) {}

    /**
     * @param list<string> $tagSlugs
     * @param list<string> $categoryIds
     * @param list<string> $categorySlugs
     *
     * @return LengthAwarePaginator<int, mixed>
     */
    public function execute(
        int $page,
        int $perPage,
        ?string $authorId,
        array $tagSlugs,
        array $categoryIds,
        array $categorySlugs,
    ): LengthAwarePaginator {
        return $this->readModel->paginate($page, $perPage, $authorId, $tagSlugs, $categoryIds, $categorySlugs);
    }
}
