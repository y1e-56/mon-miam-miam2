<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromotionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('nom_promotion');
            $table->text('description')->nullable();
            $table->enum('type', ['discount', 'free_item', 'points', 'event', 'game'])->default('discount');
            $table->decimal('discount_value', 8, 2)->nullable(); // Valeur de la réduction
            $table->enum('discount_type', ['percentage', 'fixed'])->nullable(); // Type de réduction
            $table->date('date_debut');
            $table->date('date_fin');
            $table->integer('max_uses')->nullable(); // Nombre maximum d'utilisations
            $table->integer('current_uses')->default(0); // Utilisations actuelles
            $table->boolean('is_featured')->default(false); // Mise en avant
            $table->boolean('is_active')->default(true); // Active
            $table->string('code')->nullable()->unique(); // Code promo optionnel
            $table->json('conditions')->nullable(); // Conditions spéciales
            $table->timestamps();

            $table->index(['date_debut', 'date_fin']);
            $table->index(['is_active', 'is_featured']);
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('promotions');
    }
}
