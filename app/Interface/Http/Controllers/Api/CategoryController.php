<?php

declare(strict_types=1);

namespace App\Interface\Http\Controllers\Api;

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

final class CategoryController
{
    public function index(): AnonymousResourceCollection
    {
        /** @var \Illuminate\Database\Eloquent\Collection<int, CategoryModel> $cats */
        $cats = CategoryModel::query()
            ->with('children:id,parent_id,name,slug')
            ->orderBy('name')
            ->get();

        return JsonResource::collection($cats);
    }
}
