<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Infrastructure\Persistence\Eloquent\Models\CategoryModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $roots = ['General', 'Tech', 'Life'];
        $ids = [];

        foreach ($roots as $name) {
            $ids[$name] = CategoryModel::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'slug' => Str::slug($name)],
            )->id;
        }

        // children examples
        foreach ([['Tech', 'Laravel'], ['Tech', 'PHP'], ['Life', 'Work']] as [$parent,$child]) {
            CategoryModel::query()->firstOrCreate(
                ['slug' => Str::slug($child)],
                ['name' => $child, 'slug' => Str::slug($child), 'parent_id' => $ids[$parent] ?? null],
            );
        }
    }
}
