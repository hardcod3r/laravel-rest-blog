<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class TagModel extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'tags';

    protected $fillable = ['name', 'slug'];

    /**
     * @phpstan-return BelongsToMany<PostModel, $this>
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(PostModel::class, 'post_tag', 'tag_id', 'post_id');
    }
}
