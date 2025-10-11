<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Models;

use App\Infrastructure\Persistence\Eloquent\Observers\PostObserver;
use Database\Factories\PostModelFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[ObservedBy(PostObserver::class)]
final class PostModel extends Model
{
    /** @phpstan-use HasFactory<PostModelFactory> */
    use HasFactory;

    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'posts';

    protected $fillable = ['author_id', 'category_id', 'title', 'content', 'slug'];

    protected static function newFactory(): PostModelFactory
    {
        return PostModelFactory::new();
    }

    /** @phpstan-return BelongsTo<UserModel, PostModel> */
    public function author(): BelongsTo
    {
        /** @var BelongsTo<UserModel, PostModel> $rel */
        $rel = $this->belongsTo(UserModel::class, 'author_id');

        return $rel;
    }

    /** @phpstan-return BelongsTo<CategoryModel, PostModel> */
    public function category(): BelongsTo
    {
        /** @var BelongsTo<CategoryModel, PostModel> $rel */
        $rel = $this->belongsTo(CategoryModel::class, 'category_id');

        return $rel;
    }

    /** @phpstan-return BelongsToMany<TagModel, PostModel, Pivot, 'pivot'> */
    public function tags(): BelongsToMany
    {
        /** @var BelongsToMany<TagModel, PostModel, Pivot, 'pivot'> $rel */
        $rel = $this->belongsToMany(TagModel::class, 'post_tag', 'post_id', 'tag_id');

        return $rel;
    }

    /** @phpstan-return HasMany<CommentModel, PostModel> */
    public function comments(): HasMany
    {
        /** @var HasMany<CommentModel, PostModel> $rel */
        $rel = $this->hasMany(CommentModel::class, 'post_id');

        return $rel;
    }
}
