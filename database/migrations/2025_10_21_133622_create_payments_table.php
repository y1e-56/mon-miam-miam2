<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                // payment_method and payment_date are nullable to simplify testing and provider payloads
                $table->string('payment_method')->nullable(); // ex: mobile_money, carte_bancaire
                $table->string('payer_name')->nullable();
                $table->dateTime('payment_date')->nullable();
                // use a string status so webhook/provider values like 'pending'/'success' can be stored
                $table->string('status')->default('pending');
                $table->string('provider_reference')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
