<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Agency;
use App\Models\Booking;
use App\Services\GdsService;
use App\Services\PaymentService;
use Illuminate\Support\Str;

class TestBookingFlow extends Command
{
    protected $signature = 'test:booking-flow {--agency=AG001}';
    protected $description = 'Teste le workflow complet de réservation avec paiement et émission GDS';

    public function handle(GdsService $gdsService, PaymentService $paymentService): int
    {
        $this->info('🚀 Test du workflow AutoTravel Bridge');
        $this->newLine();

        // 1. Recherche de vols
        $this->info('1. Recherche de vols...');
        $searchCriteria = [
            'origin' => 'CDG',
            'destination' => 'DKR',
            'departure_date' => '2024-02-15',
            'passengers' => [
                'adults' => 2,
                'children' => 0,
                'infants' => 0
            ],
            'provider' => 'sabre'
        ];

        $searchResult = $gdsService->searchFlights($searchCriteria);
        
        if ($searchResult['success']) {
            $this->info('✅ Recherche réussie');
            $this->line('   Vols trouvés : ' . count($searchResult['data']['flights']));
        } else {
            $this->error('❌ Échec de la recherche : ' . $searchResult['error']);
            return 1;
        }

        // 2. Création de la réservation
        $this->info('2. Création de la réservation...');
        
        $agency = Agency::where('code', $this->option('agency'))->first();
        if (!$agency) {
            $this->error('❌ Agence non trouvée');
            return 1;
        }

        $booking = Booking::create([
            'agency_id' => $agency->id,
            'reference' => 'BK' . time() . Str::random(6),
            'customer_name' => 'Jean Dupont',
            'customer_email' => 'jean.dupont@test.com',
            'customer_phone' => '+33123456789',
            'passengers' => [
                [
                    'type' => 'adult',
                    'first_name' => 'Jean',
                    'last_name' => 'Dupont',
                    'birth_date' => '1985-05-15',
                    'passport_number' => '123456789'
                ],
                [
                    'type' => 'adult',
                    'first_name' => 'Marie',
                    'last_name' => 'Dupont',
                    'birth_date' => '1988-03-20',
                    'passport_number' => '987654321'
                ]
            ],
            'flight_details' => [
                'flight_number' => 'AF123',
                'departure' => 'CDG',
                'arrival' => 'DKR',
                'departure_time' => '2024-02-15T10:00:00',
                'arrival_time' => '2024-02-15T14:30:00'
            ],
            'total_amount' => 350.00,
            'commission_amount' => $agency->getCommissionAmount(350.00),
            'net_amount' => 350.00 - $agency->getCommissionAmount(350.00),
            'status' => 'pending',
            'payment_status' => 'pending',
            'booking_date' => now(),
            'travel_date' => '2024-02-15'
        ]);

        $this->info('✅ Réservation créée');
        $this->line('   Référence : ' . $booking->reference);
        $this->line('   Montant total : ' . $booking->total_amount . ' €');
        $this->line('   Commission : ' . $booking->commission_amount . ' €');
        $this->line('   Montant net : ' . $booking->net_amount . ' €');

        // 3. Traitement du paiement
        $this->info('3. Traitement du paiement...');
        
        $paymentData = [
            'payment_method' => 'card',
            'provider' => 'stripe',
            'currency' => 'EUR',
            'payment_method_id' => 'pm_test_' . Str::random(24),
            'return_url' => 'https://test.com/confirmation'
        ];

        $paymentResult = $paymentService->processPayment($booking, $paymentData);
        
        if ($paymentResult['success']) {
            $this->info('✅ Paiement traité avec succès');
            $this->line('   Transaction ID : ' . $paymentResult['transaction_id']);
            $this->line('   Split effectué :');
            $this->line('     - IATA/BSP : ' . $paymentResult['split_details']['net'] . ' €');
            $this->line('     - Agence : ' . $paymentResult['split_details']['commission'] . ' €');
        } else {
            $this->error('❌ Échec du paiement : ' . $paymentResult['error']);
            return 1;
        }

        // 4. Émission GDS
        $this->info('4. Émission dans le GDS...');
        
        $gdsResult = $gdsService->createBooking($booking);
        
        if ($gdsResult['success']) {
            $this->info('✅ Réservation GDS créée');
            $this->line('   PNR : ' . ($booking->fresh()->pnr ?? 'N/A'));
        } else {
            $this->error('❌ Échec de la création GDS : ' . $gdsResult['error']);
            return 1;
        }

        // 5. Émission du ticket
        $this->info('5. Émission du ticket...');
        
        $ticketResult = $gdsService->issueTicket($booking);
        
        if ($ticketResult['success']) {
            $this->info('✅ Ticket émis');
            $this->line('   Numéro de ticket : ' . ($booking->fresh()->ticket_number ?? 'N/A'));
        } else {
            $this->error('❌ Échec de l\'émission du ticket : ' . $ticketResult['error']);
            return 1;
        }

        // 6. Résumé final
        $this->newLine();
        $this->info('🎉 Workflow terminé avec succès !');
        $this->newLine();
        
        $finalBooking = $booking->fresh();
        $this->table(
            ['Champ', 'Valeur'],
            [
                ['Référence', $finalBooking->reference],
                ['Statut', $finalBooking->status],
                ['Statut paiement', $finalBooking->payment_status],
                ['PNR', $finalBooking->pnr ?? 'N/A'],
                ['Numéro ticket', $finalBooking->ticket_number ?? 'N/A'],
                ['Montant total', $finalBooking->total_amount . ' €'],
                ['Commission', $finalBooking->commission_amount . ' €'],
                ['Montant net', $finalBooking->net_amount . ' €'],
            ]
        );

        return 0;
    }
} 