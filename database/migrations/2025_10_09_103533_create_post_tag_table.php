<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('post_tag', function(Blueprint $t) {
            $t->uuid('post_id');
            $t->uuid('tag_id');
            $t->primary(['post_id', 'tag_id']);
            $t->foreign('post_id')->references('id')->on('posts')->cascadeOnDelete();
            $t->foreign('tag_id')->references('id')->on('tags')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_tag');
    }
};
