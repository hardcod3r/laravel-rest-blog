<?php

declare(strict_types=1);

namespace App\Domain\Posts\Entities;

use App\Domain\Posts\ValueObjects\Slug;
use DateTimeImmutable;

final class Post
{
    public function __construct(
        public ?string $id,
        public string $authorId,
        public ?string $categoryId,
        public string $title,
        public string $content,
        public Slug $slug,
        public ?DateTimeImmutable $createdAt = null,
        public ?DateTimeImmutable $updatedAt = null,
    ) {}
}
