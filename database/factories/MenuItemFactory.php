<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(500, 5000),
            'is_available' => $this->faker->boolean(90),
            'category' => $this->faker->randomElement(['Entrée', 'Plat', 'Dessert', 'Boisson']),
            'image_url' => null,
        ];
    }
}
