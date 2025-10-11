<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function(Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('post_id');
            $t->uuid('user_id');
            $t->text('body');
            $t->timestamps();

            $t->index(['post_id', 'created_at']);
            $t->foreign('post_id')->references('id')->on('posts')->cascadeOnDelete();
            $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
