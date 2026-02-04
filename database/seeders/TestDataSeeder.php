<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\GdsTransaction;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌍 Création de données de test pour le tableau de bord...');

        // Récupérer les agences existantes
        $agencies = Agency::all();
        
        if ($agencies->isEmpty()) {
            $this->command->error('❌ Aucune agence trouvée. Exécutez d\'abord AgencySeeder.');
            return;
        }

        // Créer des réservations de test pour les 30 derniers jours
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $bookingsCount = rand(1, 5); // 1 à 5 réservations par jour
            
            for ($j = 0; $j < $bookingsCount; $j++) {
                $agency = $agencies->random();
                $amount = rand(500, 3000); // 500€ à 3000€
                $commissionRate = $agency->commission_rate;
                $commissionAmount = ($amount * $commissionRate) / 100;
                $netAmount = $amount - $commissionAmount;
                
                $booking = Booking::create([
                    'agency_id' => $agency->id,
                    'reference' => 'BK' . time() . rand(1000, 9999) . $i . $j,
                    'customer_name' => $this->getRandomCustomerName(),
                    'customer_email' => $this->getRandomEmail(),
                    'customer_phone' => $this->getRandomPhone(),
                    'passengers' => [
                        'adults' => rand(1, 4),
                        'children' => rand(0, 2),
                        'infants' => rand(0, 1)
                    ],
                    'flight_details' => [
                        'origin' => $this->getRandomAirport(),
                        'destination' => $this->getRandomAirport(),
                        'departure_date' => $date->addDays(rand(7, 90))->format('Y-m-d'),
                        'return_date' => $date->addDays(rand(7, 21))->format('Y-m-d'),
                        'airline' => $this->getRandomAirline(),
                        'flight_number' => $this->getRandomFlightNumber()
                    ],
                    'total_amount' => $amount,
                    'commission_amount' => $commissionAmount,
                    'net_amount' => $netAmount,
                    'status' => $this->getRandomStatus(),
                    'payment_status' => $this->getRandomPaymentStatus(),
                    'pnr' => $this->getRandomPNR(),
                    'ticket_number' => $this->getRandomTicketNumber(),
                    'booking_date' => $date,
                    'travel_date' => $date->addDays(rand(7, 90)),
                    'gds_response' => [
                        'provider' => $agency->gds_config['provider'] ?? 'sabre',
                        'status' => 'confirmed'
                    ]
                ]);

                // Créer un paiement pour cette réservation
                if ($booking->payment_status === 'paid') {
                    $payment = Payment::create([
                        'booking_id' => $booking->id,
                        'agency_id' => $agency->id,
                        'payment_reference' => 'PAY' . time() . rand(1000, 9999) . $i . $j,
                        'amount' => $booking->total_amount,
                        'currency' => 'EUR',
                        'payment_method' => $this->getRandomPaymentMethod(),
                        'payment_provider' => $this->getRandomPaymentProvider(),
                        'commission_amount' => $booking->commission_amount,
                        'net_amount' => $booking->net_amount,
                        'status' => 'successful',
                        'transaction_id' => $this->getRandomTransactionId(),
                        'gateway_response' => [
                            'status' => 'success',
                            'transaction_id' => $this->getRandomTransactionId()
                        ],
                        'processed_at' => $date
                    ]);

                    // Créer une transaction GDS
                    GdsTransaction::create([
                        'booking_id' => $booking->id,
                        'gds_provider' => $agency->gds_config['provider'] ?? 'sabre',
                        'operation_type' => 'book',
                        'request_data' => [
                            'booking_reference' => $booking->reference,
                            'passengers' => $booking->passengers
                        ],
                        'response_data' => [
                            'pnr' => $booking->pnr,
                            'status' => 'confirmed'
                        ],
                        'status' => 'successful',
                        'processed_at' => $date
                    ]);
                }
            }
        }

        $this->command->info('✅ Données de test créées avec succès !');
        $this->command->info('📊 Statistiques générées :');
        $this->command->info('   - Réservations : ' . Booking::count());
        $this->command->info('   - Paiements : ' . Payment::count());
        $this->command->info('   - Transactions GDS : ' . GdsTransaction::count());
    }

    private function getRandomCustomerName(): string
    {
        $firstNames = ['Jean', 'Marie', 'Pierre', 'Sophie', 'Michel', 'Isabelle', 'François', 'Catherine', 'Philippe', 'Nathalie'];
        $lastNames = ['Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit', 'Durand', 'Leroy', 'Moreau'];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }

    private function getRandomEmail(): string
    {
        $domains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'];
        $name = strtolower(str_replace(' ', '.', $this->getRandomCustomerName()));
        
        return $name . '@' . $domains[array_rand($domains)];
    }

    private function getRandomPhone(): string
    {
        return '+33' . rand(100000000, 999999999);
    }

    private function getRandomAirport(): string
    {
        $airports = ['CDG', 'ORY', 'NCE', 'MRS', 'TLS', 'BOD', 'LYS', 'DKR', 'ABJ', 'BKO', 'OUA', 'LAD'];
        return $airports[array_rand($airports)];
    }

    private function getRandomAirline(): string
    {
        $airlines = ['Air France', 'Lufthansa', 'British Airways', 'Iberia', 'KLM', 'Swiss', 'Austrian', 'Brussels Airlines'];
        return $airlines[array_rand($airlines)];
    }

    private function getRandomFlightNumber(): string
    {
        $airlines = ['AF', 'LH', 'BA', 'IB', 'KL', 'LX', 'OS', 'SN'];
        return $airlines[array_rand($airlines)] . rand(100, 9999);
    }

    private function getRandomStatus(): string
    {
        $statuses = ['confirmed', 'pending', 'cancelled'];
        $weights = [70, 20, 10]; // 70% confirmées, 20% en attente, 10% annulées
        
        return $this->getWeightedRandom($statuses, $weights);
    }

    private function getRandomPaymentStatus(): string
    {
        $statuses = ['paid', 'pending', 'failed'];
        $weights = [80, 15, 5]; // 80% payées, 15% en attente, 5% échouées
        
        return $this->getWeightedRandom($statuses, $weights);
    }

    private function getRandomPaymentMethod(): string
    {
        $methods = ['card', 'bank_transfer', 'digital_wallet'];
        return $methods[array_rand($methods)];
    }

    private function getRandomPaymentProvider(): string
    {
        $providers = ['stripe', 'paypal', 'flutterwave', 'paystack'];
        return $providers[array_rand($providers)];
    }

    private function getRandomPNR(): string
    {
        return strtoupper(substr(md5(rand()), 0, 6));
    }

    private function getRandomTicketNumber(): string
    {
        return rand(100000000000, 999999999999);
    }

    private function getRandomTransactionId(): string
    {
        $prefixes = ['txn_', 'pi_', 'ch_', 'py_'];
        return $prefixes[array_rand($prefixes)] . strtolower(substr(md5(rand()), 0, 24));
    }

    private function getWeightedRandom(array $items, array $weights): string
    {
        $totalWeight = array_sum($weights);
        $random = rand(1, $totalWeight);
        
        $currentWeight = 0;
        foreach ($items as $index => $item) {
            $currentWeight += $weights[$index];
            if ($random <= $currentWeight) {
                return $item;
            }
        }
        
        return $items[0]; // Fallback
    }
} 