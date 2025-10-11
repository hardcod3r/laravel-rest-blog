<?php

declare(strict_types=1);

namespace App\Application\Transformers;

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\TagModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PostModel
 *
 * @property-read PostModel $resource
 */
final class PostDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray($req): array
    {
        /** @var PostModel $post */
        $post = $this->resource;

        /** @var UserModel|null $author */
        $author = $post->author;

        return [
            'id' => (string) $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'content' => $post->content,
            'author' => [
                'id' => $author ? (string) $author->id : null,
                'name' => $author?->name,
                'email' => $author?->email,
            ],
            'category' => $this->whenLoaded('category', function() use ($post): ?array {
                /** @var CategoryModel|null $cat */
                $cat = $post->category;

                return $cat ? [
                    'id' => (string) $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                ] : null;
            }),
            'tags' => $this->whenLoaded('tags', function() use ($post): array {
                /** @var \Illuminate\Database\Eloquent\Collection<int, TagModel> $tags */
                $tags = $post->tags;

                return $tags->map(
                    fn (TagModel $t): array => [
                        'id' => (string) $t->id,
                        'name' => $t->name,
                        'slug' => $t->slug,
                    ],
                )->values()->all();
            }),
            'created_at' => $post->created_at?->toISOString(),
            'updated_at' => $post->updated_at?->toISOString(),
        ];
    }
}
