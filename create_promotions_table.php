<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::dropIfExists('promotions');

Schema::create('promotions', function (Blueprint $table) {
    $table->id();
    $table->string('nom_promotion');
    $table->text('description')->nullable();
    $table->enum('type', ['discount', 'free_item', 'points', 'event', 'game'])->default('discount');
    $table->decimal('discount_value', 8, 2)->nullable();
    $table->enum('discount_type', ['percentage', 'fixed'])->nullable();
    $table->date('date_debut');
    $table->date('date_fin');
    $table->integer('max_uses')->nullable();
    $table->integer('current_uses')->default(0);
    $table->boolean('is_featured')->default(false);
    $table->boolean('is_active')->default(true);
    $table->string('code')->nullable()->unique();
    $table->json('conditions')->nullable();
    $table->timestamps();

    $table->index(['date_debut', 'date_fin']);
    $table->index(['is_active', 'is_featured']);
    $table->index('code');
});

echo "✅ Table promotions créée avec succès!\n";

