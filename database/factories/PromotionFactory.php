<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    public function definition()
    {
        return [
            'nom_promotion' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'date_debut' => now()->subDays(1),
            'date_fin' => now()->addDays(10),
        ];
    }
}
