<?php

declare(strict_types=1);

namespace App\Interface\Http\Controllers\Api;

use App\Application\UseCases\CreateCommentAction;
use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use App\Interface\Http\Requests\CommentStoreRequest;
use Illuminate\Http\JsonResponse;

use function is_int;
use function is_string;

final class CommentController
{
    public function __construct(private CreateCommentAction $createComment) {}

    public function store(CommentStoreRequest $req, string $postId): JsonResponse
    {
        $u = $req->user();

        if (! $u instanceof UserModel) {
            abort(401);
        }

        $rawBody = $req->input('body');

        if (! is_string($rawBody)) {
            abort(422, 'Invalid body');
        }
        $body = $rawBody;

        // user id as string
        $userId = is_string($u->id) ? $u->id : (is_int($u->id) ? (string) $u->id : '');

        /** @var CommentModel $m */
        $m = $this->createComment->execute(
            postId: $postId,
            userId: $userId,
            body: $body,
        );

        /** @var UserModel|null $userModel */
        $userModel = $m->user;
        /** @var PostModel|null $postModel */
        $postModel = $m->post;

        // ids and fields with safe typing
        $commentId = is_string($m->id) ? $m->id : (is_int($m->id) ? (string) $m->id : null);
        $userOut = [
            'id' => $userModel && is_string($userModel->id) ? $userModel->id : ($userModel && is_int($userModel->id) ? (string) $userModel->id : null),
            'name' => $userModel && is_string($userModel->name) ? $userModel->name : null,
        ];
        $postOut = [
            'id' => $postModel && is_string($postModel->id) ? $postModel->id : ($postModel && is_int($postModel->id) ? (string) $postModel->id : null),
            'title' => $postModel && is_string($postModel->title) ? $postModel->title : null,
            'slug' => $postModel && is_string($postModel->slug) ? $postModel->slug : null,
        ];

        $createdAtIso = null;
        $createdAt = $m->created_at;

        if ($createdAt instanceof \Illuminate\Support\Carbon) {
            $createdAtIso = $createdAt->toISOString();
        }

        return response()->json([
            'id' => $commentId,
            'body' => is_string($m->body) ? $m->body : null,
            'user' => $userOut,
            'post' => $postOut,
            'created_at' => $createdAtIso,
        ], 201);
    }
}
