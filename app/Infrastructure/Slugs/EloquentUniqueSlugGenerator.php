<?php

declare(strict_types=1);

namespace App\Infrastructure\Slugs;

use App\Domain\Posts\Services\Contracts\UniqueSlugGeneratorInterface;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use Illuminate\Support\Str;

final class EloquentUniqueSlugGenerator implements UniqueSlugGeneratorInterface
{
    public function generateForTitle(string $title, ?string $ignorePostId = null): string
    {
        $base = Str::slug($title) ?: 'n-a';

        if (! $this->exists($base, $ignorePostId)) {
            return $base;
        }

        $i = 2;

        while ($this->exists("{$base}-{$i}", $ignorePostId)) {
            $i++;
        }

        return "{$base}-{$i}";
    }

    private function exists(string $slug, ?string $ignorePostId): bool
    {
        return PostModel::query()
            ->where('slug', $slug)
            ->when($ignorePostId, fn ($q) => $q->where('id', '!=', $ignorePostId))
            ->exists();
    }
}
