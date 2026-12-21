<?php

namespace Database\Factories;

use App\Models\ServicePackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServicePackage>
 */
class ServicePackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Servis '.fake()->words(2, true),
            'vehicle_type' => fake()->randomElement(['motor', 'mobil', 'truk', 'bus']),
            'price' => fake()->numberBetween(50000, 1000000),
        ];
    }
}
