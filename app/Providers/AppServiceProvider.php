<?php

declare(strict_types=1);

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Factory::guessFactoryNamesUsing([self::class, 'factoryNameForModel']);

        Scramble::configure()
            ->withDocumentTransformers(function(OpenApi $openApi): void {
                /** @var SecurityScheme $scheme */
                $scheme = SecurityScheme::http('bearer'); // library δηλώνει mixed
                $openApi->secure($scheme);
            });
    }

    /**
     * @phpstan-param class-string<Model> $modelName
     *
     * @phpstan-return class-string<Factory<Model>>
     */
    public static function factoryNameForModel(string $modelName): string
    {
        /** @var class-string<Factory<Model>> $factory */
        $factory = 'Database\\Factories\\' . class_basename($modelName) . 'Factory';

        return $factory;
    }
}
