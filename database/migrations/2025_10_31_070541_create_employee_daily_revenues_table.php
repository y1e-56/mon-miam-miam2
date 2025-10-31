<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeDailyRevenuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_daily_revenues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->date('revenue_date')->index(); // Date du CA (pour faciliter les requêtes journalières)
            $table->decimal('revenue', 10, 2)->default(0); // Chiffre d'affaires du jour en FCFA
            $table->integer('orders_count')->default(0); // Nombre de commandes validées ce jour
            $table->timestamps();

            // Index unique pour un employé par jour
            $table->unique(['employee_id', 'revenue_date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_daily_revenues');
    }
}
