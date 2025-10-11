<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function(Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('author_id');        // users.id (uuid)
            $t->uuid('category_id')->nullable();
            $t->string('title');
            $t->text('content');
            $t->string('slug')->unique();
            $t->timestamps();

            $t->index(['id', 'slug']);
            $t->foreign('author_id')->references('id')->on('users')->cascadeOnDelete();
            $t->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
