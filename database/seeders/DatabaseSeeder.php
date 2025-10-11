<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use App\Infrastructure\Persistence\Eloquent\Models\CommentModel;
use App\Infrastructure\Persistence\Eloquent\Models\PostModel;
use App\Infrastructure\Persistence\Eloquent\Models\TagModel;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // basic seeds
        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
        ]);

        /** @var Collection<int, UserModel> $users */
        $users = UserModel::factory()->count(5)->create();

        /** @var Collection<int, CategoryModel> $categories */
        $categories = CategoryModel::query()->get();

        /** @var Collection<int, TagModel> $tags */
        $tags = TagModel::query()->get();

        // 10 posts (random user, random category, attach tags)
        $rawPosts = PostModel::factory()->count(10)->make();

        /** @var Collection<int, PostModel> $posts */
        $posts = $rawPosts;

        $posts->each(function(PostModel $post) use ($users, $categories, $tags): void {
            /** @var UserModel $author */
            $author = $users->random();
            $post->author_id = $author->id;

            /** @var CategoryModel|null $category */
            $category = $categories->isNotEmpty() ? $categories->random() : null;
            $post->category_id = $category?->id;

            $post->save();

            // attach "new" + 1–3 random tags
            $nonNewTags = $tags->where('slug', '!=', 'new');

            if ($nonNewTags->isNotEmpty()) {
                $attach = $nonNewTags
                    ->random(rand(1, min(3, $nonNewTags->count())))
                    ->pluck('id')
                    ->all();
                $post->tags()->syncWithoutDetaching(array_unique($attach));
            }
        });

        // comments: 2–4 per post (random user)
        foreach ($posts as $post) {
            /** @var PostModel $post */
            $rawComments = CommentModel::factory()->count(rand(2, 4))->make();

            /** @var Collection<int, CommentModel> $comments */
            $comments = $rawComments;

            $comments->each(function(CommentModel $comment) use ($post, $users): void {
                /** @var UserModel $user */
                $user = $users->random();
                $comment->post_id = $post->id;
                $comment->user_id = $user->id;
                $comment->save();
            });
        }
    }
}
