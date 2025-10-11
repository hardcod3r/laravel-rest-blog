<?php

declare(strict_types=1);

namespace App\Application\Queries\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PostReadModelInterface
{
    /**
     * @param list<string> $tagSlugs
     * @param list<string> $categoryIds
     * @param list<string> $categorySlugs
     *
     * @return LengthAwarePaginator<int, mixed>
     */
    public function paginate(
        int $page,
        int $perPage,
        ?string $authorId = null,
        array $tagSlugs = [],
        array $categoryIds = [],
        array $categorySlugs = [],
    ): LengthAwarePaginator;
}
