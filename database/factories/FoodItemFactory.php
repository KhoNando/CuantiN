<?php

namespace Database\Factories;
use App\Models\FoodItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FoodItem>
 */
class FoodItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = FoodItem::class;
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['Dimsum', 'Ala Carte', 'Drink', 'Dessert']),
            'name' => $this->faker->word,
            'description' => $this->faker->sentence(10),
            'image' => $this->faker->imageUrl(640, 480, 'food')
        ];
    }
}
