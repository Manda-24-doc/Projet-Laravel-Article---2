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
        Schema::create('reactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('article_id');
            $table->unsignedBigInteger('client_id');

            $table->timestamps();

            // Empêcher le doublon
            $table->foreign('article_id')
                ->references('id')->on('articles')
                ->onDelete('cascade'); // Supprrimer les réactions si l'article est supprimé

            $table->foreign('client_id')
                ->references('id')->on('clients')
                ->onDelete('cascade'); // Supprrimer les réactions si le client est supprimé

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reactions');
    }
};
