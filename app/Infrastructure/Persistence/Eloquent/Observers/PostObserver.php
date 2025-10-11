<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Observers;

use App\Domain\Posts\Services\Contracts\UniqueSlugGeneratorInterface;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\TagModel;

final class PostObserver
{
    public function __construct(private UniqueSlugGeneratorInterface $slugs) {}

    public function creating(PostModel $post): void
    {
        // unique slug for new post
        $post->slug = $this->slugs->generateForTitle($post->title, null);
    }

    public function created(PostModel $post): void
    {
        // auto-tag "new"
        $tag = TagModel::query()->firstOrCreate(['slug' => 'new'], ['name' => 'new', 'slug' => 'new']);
        $post->tags()->syncWithoutDetaching([$tag->id]);
    }

    public function updating(PostModel $post): void
    {
        // if title changed, unique slug
        if ($post->isDirty('title')) {
            $post->slug = $this->slugs->generateForTitle($post->title, (string) $post->id);
        }
    }

    public function updated(PostModel $post): void
    {
        // if title or content changed, auto-tag "edited"
        if ($post->wasChanged(['title', 'content'])) {
            $tag = TagModel::query()->firstOrCreate(['slug' => 'edited'], ['name' => 'edited', 'slug' => 'edited']);
            $post->tags()->syncWithoutDetaching([$tag->id]);
        }
    }
}
