<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class CategoryModel extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'categories';

    protected $fillable = ['parent_id', 'name', 'slug'];

    /** @phpstan-return BelongsTo<CategoryModel, CategoryModel> */
    public function parent(): BelongsTo
    {
        /** @var BelongsTo<CategoryModel, CategoryModel> $rel */
        $rel = $this->belongsTo(self::class, 'parent_id');

        return $rel;
    }

    /** @phpstan-return HasMany<CategoryModel, CategoryModel> */
    public function children(): HasMany
    {
        /** @var HasMany<CategoryModel, CategoryModel> $rel */
        $rel = $this->hasMany(self::class, 'parent_id');

        return $rel;
    }

    /** @phpstan-return HasMany<PostModel, CategoryModel> */
    public function posts(): HasMany
    {
        /** @var HasMany<PostModel, CategoryModel> $rel */
        $rel = $this->hasMany(PostModel::class, 'category_id');

        return $rel;
    }
}
