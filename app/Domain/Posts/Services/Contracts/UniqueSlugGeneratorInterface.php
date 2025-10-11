<?php

declare(strict_types=1);

namespace App\Domain\Posts\Services\Contracts;

interface UniqueSlugGeneratorInterface
{
    public function generateForTitle(string $title, ?string $ignorePostId = null): string;
}
