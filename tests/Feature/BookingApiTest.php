<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Agency;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class BookingApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_search_flights(): void
    {
        $response = $this->postJson('/api/v1/flights/search', [
            'origin' => 'CDG',
            'destination' => 'DKR',
            'departure_date' => '2024-02-15',
            'passengers' => [
                'adults' => 2,
                'children' => 0,
                'infants' => 0
            ],
            'class' => 'economy',
            'provider' => 'sabre'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'flights' => [
                            '*' => [
                                'flight_number',
                                'departure',
                                'arrival',
                                'departure_time',
                                'arrival_time',
                                'price',
                                'currency'
                            ]
                        ]
                    ],
                    'provider'
                ]);
    }

    public function test_can_create_booking(): void
    {
        // Créer une agence de test
        $agency = Agency::factory()->create([
            'code' => 'AG001',
            'status' => 'active'
        ]);

        $response = $this->postJson('/api/v1/bookings', [
            'agency_code' => 'AG001',
            'flight_details' => [
                'flight_number' => 'AF123',
                'departure' => 'CDG',
                'arrival' => 'DKR',
                'departure_time' => '2024-02-15T10:00:00',
                'arrival_time' => '2024-02-15T14:30:00'
            ],
            'passengers' => [
                [
                    'type' => 'adult',
                    'first_name' => 'Jean',
                    'last_name' => 'Dupont',
                    'birth_date' => '1985-05-15',
                    'passport_number' => '123456789'
                ]
            ],
            'customer_name' => 'Jean Dupont',
            'customer_email' => 'jean.dupont@email.com',
            'customer_phone' => '+33123456789',
            'travel_date' => '2024-02-15',
            'total_amount' => 350.00
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'booking_id',
                        'reference',
                        'total_amount',
                        'commission_amount',
                        'net_amount',
                        'status'
                    ]
                ]);

        // Vérifier que la réservation a été créée en base
        $this->assertDatabaseHas('bookings', [
            'agency_id' => $agency->id,
            'customer_name' => 'Jean Dupont',
            'total_amount' => 350.00
        ]);
    }

    public function test_cannot_create_booking_with_invalid_agency(): void
    {
        $response = $this->postJson('/api/v1/bookings', [
            'agency_code' => 'INVALID',
            'flight_details' => [],
            'passengers' => [],
            'customer_name' => 'Test',
            'customer_email' => 'test@test.com',
            'customer_phone' => '+33123456789',
            'travel_date' => '2024-02-15',
            'total_amount' => 350.00
        ]);

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'error' => 'Agence non trouvée ou inactive'
                ]);
    }

    public function test_can_get_booking_status(): void
    {
        // Créer une agence et une réservation
        $agency = Agency::factory()->create();
        $booking = Booking::factory()->create([
            'agency_id' => $agency->id,
            'reference' => 'BK123456789',
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'pnr' => 'ABC123',
            'ticket_number' => '1234567890123'
        ]);

        $response = $this->getJson('/api/v1/bookings/BK123456789/status');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'reference',
                        'status',
                        'payment_status',
                        'pnr',
                        'ticket_number',
                        'customer_name',
                        'total_amount',
                        'booking_date',
                        'travel_date',
                        'agency' => [
                            'name',
                            'code'
                        ],
                        'payments'
                    ]
                ]);
    }

    public function test_returns_404_for_invalid_booking_reference(): void
    {
        $response = $this->getJson('/api/v1/bookings/INVALID123/status');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'error' => 'Réservation non trouvée'
                ]);
    }

    public function test_validates_search_flights_input(): void
    {
        $response = $this->postJson('/api/v1/flights/search', [
            'origin' => 'INVALID', // Code aéroport invalide
            'destination' => 'DKR',
            'departure_date' => '2024-01-01', // Date passée
            'passengers' => [
                'adults' => 0, // Au moins 1 adulte requis
                'children' => 0,
                'infants' => 0
            ]
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['origin', 'departure_date', 'passengers.adults']);
    }

    public function test_validates_booking_creation_input(): void
    {
        $response = $this->postJson('/api/v1/bookings', [
            'agency_code' => 'AG001',
            'customer_email' => 'invalid-email', // Email invalide
            'total_amount' => -100, // Montant négatif
            'travel_date' => '2024-01-01' // Date passée
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['customer_email', 'total_amount', 'travel_date']);
    }
} 