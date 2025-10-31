<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, integer, boolean, time
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insérer les paramètres par défaut
        DB::table('settings')->insert([
            [
                'key' => 'opening_time',
                'value' => '08:00',
                'type' => 'time',
                'description' => 'Heure d\'ouverture du restaurant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'closing_time',
                'value' => '20:00',
                'type' => 'time',
                'description' => 'Heure de fermeture du restaurant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'points_per_1000f',
                'value' => '1',
                'type' => 'integer',
                'description' => 'Points gagnés pour 1000 F dépensés',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'points_for_1000f_discount',
                'value' => '15',
                'type' => 'integer',
                'description' => 'Points nécessaires pour une réduction de 1000 F',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'referral_bonus_points',
                'value' => '20',
                'type' => 'integer',
                'description' => 'Points bonus donnés au parrain lors d\'un parrainage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
