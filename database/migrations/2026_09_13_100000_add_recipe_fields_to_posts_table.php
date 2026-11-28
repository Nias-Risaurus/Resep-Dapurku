<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('category')->nullable()->after('title');
            $table->text('description')->nullable()->after('category');
            $table->text('ingredients')->nullable()->after('content');
            $table->text('steps')->nullable()->after('ingredients');
            $table->unsignedSmallInteger('cooking_time')->nullable()->after('steps');
            $table->string('difficulty')->nullable()->after('cooking_time');
            $table->unsignedSmallInteger('servings')->nullable()->after('difficulty');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'description',
                'ingredients',
                'steps',
                'cooking_time',
                'difficulty',
                'servings',
            ]);
        });
    }
};
