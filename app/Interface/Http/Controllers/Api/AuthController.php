<?php

declare(strict_types=1);

namespace App\Interface\Http\Controllers\Api;

use App\Application\DTOs\LoginData;
use App\Application\DTOs\RegisterData;
use App\Application\UseCases\LoginUserAction;
use App\Application\UseCases\RegisterUserAction;
use App\Interface\Http\Requests\LoginRequest;
use App\Interface\Http\Requests\RegisterRequest;
use Illuminate\Http\JsonResponse;

final class AuthController
{
    public function __construct(
        private RegisterUserAction $registerAction,
        private LoginUserAction $loginAction
    ) {}

    public function register(RegisterRequest $req): JsonResponse
    {
        $out = $this->registerAction->execute(RegisterData::fromArray($req->validated()));

        return response()->json($out, 201);
    }

    public function login(LoginRequest $req): JsonResponse
    {
        $out = $this->loginAction->execute(LoginData::fromArray($req->validated()));

        return response()->json($out);
    }
}
