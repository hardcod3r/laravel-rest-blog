<?php

declare(strict_types=1);

namespace App\Interface\Http\Controllers\Api;

use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

final class UserController
{
    public function posts(string $userId): ResourceCollection
    {
        $q = PostModel::query()
            ->with(['tags:id,name,slug', 'category:id,name,slug'])
            ->where('author_id', $userId)
            ->orderByDesc('created_at')
            ->paginate(20);

        return JsonResource::collection($q);
    }

    public function comments(string $userId): ResourceCollection
    {
        $q = CommentModel::query()
            ->with(['post:id,title,slug'])
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->paginate(50);

        return JsonResource::collection($q);
    }
}
