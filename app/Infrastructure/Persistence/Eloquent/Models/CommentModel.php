<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Database\Factories\CommentModelFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class CommentModel extends Model
{
    /** @phpstan-use HasFactory<CommentModelFactory> */
    use HasFactory;

    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'comments';

    protected $fillable = ['post_id', 'user_id', 'body'];

    protected static function newFactory(): CommentModelFactory
    {
        return CommentModelFactory::new();
    }

    /** @phpstan-return BelongsTo<PostModel, CommentModel> */
    public function post(): BelongsTo
    {
        /** @var BelongsTo<PostModel, CommentModel> $rel */
        $rel = $this->belongsTo(PostModel::class, 'post_id');

        return $rel;
    }

    /** @phpstan-return BelongsTo<UserModel, CommentModel> */
    public function user(): BelongsTo
    {
        /** @var BelongsTo<UserModel, CommentModel> $rel */
        $rel = $this->belongsTo(UserModel::class, 'user_id');

        return $rel;
    }
}
