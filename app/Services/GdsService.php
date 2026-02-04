<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\GdsTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GdsService
{
    private array $providers = [
        'sabre' => [
            'base_url' => 'https://api.sabre.com',
            'api_key' => null,
            'secret' => null
        ],
        'amadeus' => [
            'base_url' => 'https://test.api.amadeus.com',
            'api_key' => null,
            'secret' => null
        ]
    ];

    public function searchFlights(array $searchCriteria): array
    {
        $provider = $searchCriteria['provider'] ?? 'sabre';
        
        try {
            $response = $this->makeRequest($provider, 'search', $searchCriteria);
            
            return [
                'success' => true,
                'data' => $response,
                'provider' => $provider
            ];
        } catch (\Exception $e) {
            Log::error('GDS Search failed', [
                'provider' => $provider,
                'error' => $e->getMessage(),
                'criteria' => $searchCriteria
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'provider' => $provider
            ];
        }
    }

    public function createBooking(Booking $booking): array
    {
        $provider = $booking->agency->gds_config['provider'] ?? 'sabre';
        
        try {
            $bookingData = $this->prepareBookingData($booking);
            $response = $this->makeRequest($provider, 'book', $bookingData);
            
            // Enregistrer la transaction GDS
            GdsTransaction::create([
                'booking_id' => $booking->id,
                'gds_provider' => $provider,
                'operation_type' => 'book',
                'request_data' => $bookingData,
                'response_data' => $response,
                'status' => 'successful',
                'processed_at' => now()
            ]);
            
            // Mettre à jour le booking avec le PNR
            if (isset($response['pnr'])) {
                $booking->update([
                    'pnr' => $response['pnr'],
                    'status' => 'confirmed',
                    'gds_response' => $response
                ]);
            }
            
            return [
                'success' => true,
                'data' => $response,
                'pnr' => $response['pnr'] ?? null
            ];
        } catch (\Exception $e) {
            Log::error('GDS Booking failed', [
                'booking_id' => $booking->id,
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);
            
            // Enregistrer l'échec
            GdsTransaction::create([
                'booking_id' => $booking->id,
                'gds_provider' => $provider,
                'operation_type' => 'book',
                'request_data' => $bookingData ?? [],
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'processed_at' => now()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function issueTicket(Booking $booking): array
    {
        $provider = $booking->agency->gds_config['provider'] ?? 'sabre';
        
        try {
            $ticketData = [
                'pnr' => $booking->pnr,
                'passengers' => $booking->passengers,
                'payment_info' => [
                    'amount' => $booking->net_amount,
                    'currency' => 'EUR'
                ]
            ];
            
            $response = $this->makeRequest($provider, 'ticket', $ticketData);
            
            // Enregistrer la transaction
            GdsTransaction::create([
                'booking_id' => $booking->id,
                'gds_provider' => $provider,
                'operation_type' => 'ticket',
                'request_data' => $ticketData,
                'response_data' => $response,
                'status' => 'successful',
                'processed_at' => now()
            ]);
            
            // Mettre à jour avec le numéro de ticket
            if (isset($response['ticket_number'])) {
                $booking->update([
                    'ticket_number' => $response['ticket_number'],
                    'gds_response' => array_merge($booking->gds_response ?? [], $response)
                ]);
            }
            
            return [
                'success' => true,
                'ticket_number' => $response['ticket_number'] ?? null,
                'data' => $response
            ];
        } catch (\Exception $e) {
            Log::error('GDS Ticketing failed', [
                'booking_id' => $booking->id,
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function checkAvailability(array $availabilityCriteria): array
    {
        $provider = $availabilityCriteria['provider'] ?? 'sabre';
        
        try {
            $response = $this->makeRequest($provider, 'availability', $availabilityCriteria);
            
            return [
                'success' => true,
                'data' => $response,
                'provider' => $provider
            ];
        } catch (\Exception $e) {
            Log::error('GDS Availability check failed', [
                'provider' => $provider,
                'error' => $e->getMessage(),
                'criteria' => $availabilityCriteria
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'provider' => $provider
            ];
        }
    }

    public function createBookingFromData(array $bookingData): array
    {
        $provider = $bookingData['provider'] ?? 'sabre';
        
        try {
            $response = $this->makeRequest($provider, 'book', $bookingData);
            
            return [
                'success' => true,
                'data' => $response,
                'pnr' => $response['pnr'] ?? null
            ];
        } catch (\Exception $e) {
            Log::error('GDS Booking creation failed', [
                'provider' => $provider,
                'error' => $e->getMessage(),
                'data' => $bookingData
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'provider' => $provider
            ];
        }
    }

    private function makeRequest(string $provider, string $operation, array $data): array
    {
        $config = $this->providers[$provider] ?? $this->providers['sabre'];
        
        // Simulation d'une réponse GDS pour le développement
        // En production, ceci serait remplacé par de vraies API calls
        return $this->simulateGdsResponse($provider, $operation, $data);
    }

    private function simulateGdsResponse(string $provider, string $operation, array $data): array
    {
        return match($operation) {
            'search' => [
                'flights' => [
                    [
                        'flight_number' => 'AF123',
                        'departure' => 'CDG',
                        'arrival' => 'DKR',
                        'departure_time' => '2024-02-15T10:00:00',
                        'arrival_time' => '2024-02-15T14:30:00',
                        'price' => 350.00,
                        'currency' => 'EUR'
                    ]
                ]
            ],
            'book' => [
                'pnr' => 'ABC123',
                'status' => 'confirmed',
                'booking_reference' => 'BK' . time()
            ],
            'ticket' => [
                'ticket_number' => '1234567890123',
                'status' => 'issued',
                'issue_date' => now()->toISOString()
            ],
            default => []
        };
    }

    private function prepareBookingData(Booking $booking): array
    {
        return [
            'passengers' => $booking->passengers,
            'flight_details' => $booking->flight_details,
            'customer_info' => [
                'name' => $booking->customer_name,
                'email' => $booking->customer_email,
                'phone' => $booking->customer_phone
            ],
            'agency_info' => [
                'iata_number' => $booking->agency->iata_number,
                'bsp_number' => $booking->agency->bsp_number
            ]
        ];
    }
} 