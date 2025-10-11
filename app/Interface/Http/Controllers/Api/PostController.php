<?php

declare(strict_types=1);

namespace App\Interface\Http\Controllers\Api;

use App\Application\Transformers\PostDetailResource;
use App\Application\Transformers\PostListResource;
use App\Application\UseCases\CreatePostAction;
use App\Application\UseCases\DeletePostAction;
use App\Application\UseCases\ListPostsAction;
use App\Application\UseCases\ShowPostAction;
use App\Application\UseCases\UpdatePostAction;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use App\Interface\Http\Requests\ListPostsRequest;
use App\Interface\Http\Requests\PostStoreRequest;
use App\Interface\Http\Requests\PostUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

use function is_string;

final class PostController
{
    public function __construct(
        private ListPostsAction $listPosts,
        private CreatePostAction $createPost,
        private ShowPostAction $showPost,
        private UpdatePostAction $updatePost,
        private DeletePostAction $deletePost,
    ) {}

    public function index(ListPostsRequest $req): ResourceCollection
    {
        $paginator = $this->listPosts->execute(
            page: $req->page(),
            perPage: $req->perPage(),
            authorId: $req->authorId(),
            tagSlugs: $req->tagSlugs(),
            categoryIds: $req->categoryIds(),
            categorySlugs: $req->categorySlugs(),
        );

        return PostListResource::collection($paginator);
    }

    public function store(PostStoreRequest $req): JsonResponse
    {
        $u = $req->user();

        if (! $u instanceof UserModel) {
            abort(401);
        }

        $rawCategory = $req->input('category_id');
        $categoryId = is_string($rawCategory) && $rawCategory !== '' ? $rawCategory : null;

        $rawTitle = $req->input('title');

        if (! is_string($rawTitle)) {
            abort(422, 'Invalid title');
        }

        $rawContent = $req->input('content');

        if (! is_string($rawContent)) {
            abort(422, 'Invalid content');
        }

        $m = $this->createPost->execute(
            authorId: $u->id,
            categoryId: $categoryId,
            title: $rawTitle,
            content: $rawContent,
        );

        return PostDetailResource::make($m)->response()->setStatusCode(201);
    }

    public function show(string $id, string $slug): PostDetailResource
    {
        $m = $this->showPost->execute($id, $slug);

        return new PostDetailResource($m);
    }

    public function update(PostUpdateRequest $req, string $id): PostDetailResource
    {
        $u = $req->user();

        if (! $u instanceof UserModel) {
            abort(401);
        }

        $categoryId = null;

        if ($req->has('category_id')) {
            $raw = $req->input('category_id');
            $categoryId = is_string($raw) && $raw !== '' ? $raw : null;
        }

        $title = null;

        if ($req->has('title')) {
            $raw = $req->input('title');
            $title = is_string($raw) ? $raw : null;
        }

        $content = null;

        if ($req->has('content')) {
            $raw = $req->input('content');
            $content = is_string($raw) ? $raw : null;
        }

        $m = $this->updatePost->execute(
            authUserId: $u->id,
            postId: $id,
            categoryId: $categoryId,
            title: $title,
            content: $content,
        );

        return new PostDetailResource($m);
    }

    public function destroy(Request $req, string $id): JsonResponse
    {
        $u = $req->user();

        if (! $u instanceof UserModel) {
            abort(401);
        }

        $this->deletePost->execute($u->id, $id);

        return response()->json(null, 204);
    }
}
