<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLoyaltyPointsToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Ajouter les colonnes pour les points de fidélité utilisés
            if (!Schema::hasColumn('orders', 'loyalty_points_used')) {
                $table->integer('loyalty_points_used')->nullable()->after('discount_amount');
            }
            if (!Schema::hasColumn('orders', 'points_discount')) {
                $table->decimal('points_discount', 10, 2)->nullable()->after('loyalty_points_used');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['loyalty_points_used', 'points_discount']);
        });
    }
}
