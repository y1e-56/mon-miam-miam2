<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGameHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('game_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('game_type', ['spin_wheel', 'chef_quiz', 'scratch_card', 'memory_game']);
            $table->integer('cost')->default(0); // Coût en points pour jouer
            $table->integer('points_won')->default(0); // Points gagnés
            $table->integer('net_points')->default(0); // Points nets (gagnés - coût)
            $table->string('result')->nullable(); // Résultat du jeu (ex: "15 pts", "Score: 8/10")
            $table->json('game_data')->nullable(); // Données supplémentaires du jeu
            $table->timestamps();

            $table->index(['user_id', 'game_type']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('game_histories');
    }
}
