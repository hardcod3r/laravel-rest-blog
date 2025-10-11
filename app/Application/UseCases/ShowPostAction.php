<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class ShowPostAction
{
    public function execute(string $id, string $slug): PostModel
    {
        $m = PostModel::with(['author', 'tags', 'category'])
            ->where('id', $id)->where('slug', $slug)->first();

        if (! $m) {
            throw new ModelNotFoundException();
        }

        return $m;
    }
}
