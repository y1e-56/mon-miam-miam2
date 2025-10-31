<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCodeAndDiscountToPromotions extends Migration
{
    public function up()
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->string('code')->nullable()->unique()->after('nom_promotion');
            $table->decimal('discount_amount', 10, 2)->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn(['code', 'discount_amount']);
        });
    }
}
