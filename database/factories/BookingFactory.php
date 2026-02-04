<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'reference' => 'BK' . time() . Str::random(6),
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->safeEmail(),
            'customer_phone' => $this->faker->phoneNumber(),
            'passengers' => [
                [
                    'type' => 'adult',
                    'first_name' => $this->faker->firstName(),
                    'last_name' => $this->faker->lastName(),
                    'birth_date' => $this->faker->date(),
                    'passport_number' => $this->faker->numerify('##########')
                ]
            ],
            'flight_details' => [
                'flight_number' => $this->faker->randomElement(['AF', 'SN', 'TK', 'ET']) . $this->faker->numberBetween(100, 999),
                'departure' => $this->faker->randomElement(['CDG', 'ORY', 'NCE', 'MRS']),
                'arrival' => $this->faker->randomElement(['DKR', 'ABJ', 'DLA', 'LAG']),
                'departure_time' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d\TH:i:s'),
                'arrival_time' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d\TH:i:s')
            ],
            'total_amount' => $this->faker->randomFloat(2, 200, 1000),
            'commission_amount' => $this->faker->randomFloat(2, 10, 50),
            'net_amount' => $this->faker->randomFloat(2, 150, 950),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled', 'failed']),
            'pnr' => $this->faker->bothify('???###'),
            'ticket_number' => $this->faker->numerify('##############'),
            'gds_response' => [
                'provider' => $this->faker->randomElement(['sabre', 'amadeus', 'galileo']),
                'status' => 'success'
            ],
            'payment_status' => $this->faker->randomElement(['pending', 'paid', 'failed', 'refunded']),
            'booking_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'travel_date' => $this->faker->dateTimeBetween('now', '+3 months')
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'payment_status' => 'refunded',
        ]);
    }
} 