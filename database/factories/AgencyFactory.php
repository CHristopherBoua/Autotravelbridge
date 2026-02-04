<?php

namespace Database\Factories;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AgencyFactory extends Factory
{
    protected $model = Agency::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'code' => 'AG' . $this->faker->unique()->numberBetween(100, 999),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'city' => $this->faker->city(),
            'country' => $this->faker->country(),
            'iata_number' => $this->faker->numerify('########'),
            'bsp_number' => 'BSP' . $this->faker->numerify('###'),
            'commission_rate' => $this->faker->randomFloat(2, 3, 10),
            'status' => $this->faker->randomElement(['active', 'inactive', 'suspended']),
            'api_key' => 'api_' . Str::random(32),
            'webhook_url' => $this->faker->url(),
            'payment_config' => [
                'stripe_enabled' => true,
                'flutterwave_enabled' => true,
                'default_provider' => 'stripe'
            ],
            'gds_config' => [
                'provider' => $this->faker->randomElement(['sabre', 'amadeus', 'galileo']),
                'api_key' => 'test_key_' . Str::random(16),
                'environment' => 'test'
            ]
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
} 