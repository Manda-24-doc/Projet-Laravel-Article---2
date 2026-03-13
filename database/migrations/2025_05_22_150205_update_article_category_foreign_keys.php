<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::table('article_category', function (Blueprint $table) {
            // D'abord, on supprimenles anciennes contraintes
            $table->dropForeign(['article_id']);
            $table->dropForeign(['category_id']);

            // Puis on recrée les contraintes avec les bons comportements
            $table->foreign('article_id')
            ->references('id')->on('articles')
            ->onDelete('cascade')->timestamps();

            $table->foreign('category_id')
            ->references('id')->on('categories')
            ->onDelete('restrict')->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('article_category', function (Blueprint $table) {
            // D'abord, on supprimenles anciennes contraintes
            $table->dropForeign(['article_id']);
            $table->dropForeign(['category_id']);

            // Puis on recrée les contraintes avec les bons comportements
            $table->foreign('article_id')
            ->references('id')->on('articles')
            ->onDelete('cascade')->timestamps();

            $table->foreign('category_id')
            ->references('id')->on('categories')
            ->onDelete('restrict')->timestamps();
        });
    }
};
