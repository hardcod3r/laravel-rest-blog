<?php

declare(strict_types=1);

namespace App\Domain\Posts\Entities;

use DateTimeImmutable;

final class Comment
{
    public function __construct(
        public ?string $id,
        public string $postId,
        public string $userId,
        public string $body,
        public ?DateTimeImmutable $createdAt = null,
    ) {}
}
