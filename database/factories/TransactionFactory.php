<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_name' => fake()->randomElement(['Sepatu Nike', 'Kaos Polos', 'Laptop ASUS', 'Botol Minum', 'Kopi Susu']),
            'category' => fake()->randomElement(['Fashion', 'Elektronik', 'Kuliner', 'Kebutuhan Rumah']),
            'price' => fake()->numberBetween(10000, 500000),
            'transaction_date' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
