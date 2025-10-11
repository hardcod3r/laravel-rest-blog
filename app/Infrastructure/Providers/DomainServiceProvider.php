<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Application\Notifications\Contracts\CommentNotifierInterface;
use App\Application\Queries\Contracts\PostReadModelInterface;
use App\Application\Security\Contracts\TokenIssuerInterface;
use App\Domain\Posts\Repositories\CommentRepositoryInterface;
use App\Domain\Posts\Repositories\PostRepositoryInterface;
use App\Domain\Posts\Services\Contracts\UniqueSlugGeneratorInterface;
use App\Domain\Users\Repositories\UserRepositoryInterface;
use App\Infrastructure\Notifications\CommentEmailNotifier;
use App\Infrastructure\Persistence\Eloquent\EloquentCommentRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentPostRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentUserRepository;
use App\Infrastructure\Queries\EloquentPostReadModel;
use App\Infrastructure\Security\SanctumTokenIssuer;
use App\Infrastructure\Slugs\EloquentUniqueSlugGenerator;
use Illuminate\Support\ServiceProvider;

final class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(PostRepositoryInterface::class, EloquentPostRepository::class);
        $this->app->bind(CommentRepositoryInterface::class, EloquentCommentRepository::class);
        $this->app->bind(TokenIssuerInterface::class, SanctumTokenIssuer::class);
        $this->app->bind(PostReadModelInterface::class, EloquentPostReadModel::class);
        $this->app->bind(CommentNotifierInterface::class, CommentEmailNotifier::class);
        $this->app->bind(UniqueSlugGeneratorInterface::class, EloquentUniqueSlugGenerator::class);
    }
}
