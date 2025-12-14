<?php

namespace Database\Factories;
use App\Models\Booking;
use App\Models\User;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'outlet_id' => Outlet::factory(),
            'date_time' => $this->faker->dateTimeBetween('+1 days', '+1 month'), 
            'number_of_guests' => $this->faker->numberBetween(1, 10),
        ];
    }
}
