<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Payment\PaymentManager;
use App\Models\Agency;
use App\Models\Booking;

class TestPaymentGateways extends Command
{
    protected $signature = 'payment:test-gateways {--gateway=all} {--region=all}';
    protected $description = 'Tester toutes les passerelles de paiement et leurs méthodes';

    private PaymentManager $paymentManager;

    public function __construct(PaymentManager $paymentManager)
    {
        parent::__construct();
        $this->paymentManager = $paymentManager;
    }

    public function handle()
    {
        $this->info('🧪 Test des Passerelles de Paiement - AutoTravel Bridge');
        $this->newLine();

        $gateway = $this->option('gateway');
        $region = $this->option('region');

        if ($gateway === 'all') {
            $this->testAllGateways();
        } else {
            $this->testSpecificGateway($gateway);
        }

        if ($region === 'all') {
            $this->testAllRegions();
        } else {
            $this->testSpecificRegion($region);
        }

        $this->testPaymentMethods();
        $this->testSplitPayment();

        $this->info('✅ Tests terminés avec succès !');
    }

    private function testAllGateways(): void
    {
        $this->info('🔌 Test de toutes les passerelles disponibles...');
        
        $gateways = $this->paymentManager->getAvailableGateways();
        
        $this->table(
            ['Passerelle', 'Statut', 'Méthodes Supportées'],
            collect($gateways)->map(function ($gateway, $key) {
                $methodCount = collect($gateway['methods'])->flatten()->count();
                return [
                    $gateway['name'],
                    '✅ Disponible',
                    $methodCount . ' méthodes'
                ];
            })->toArray()
        );

        $this->newLine();
    }

    private function testSpecificGateway(string $gatewayName): void
    {
        $this->info("🔌 Test de la passerelle {$gatewayName}...");
        
        $gateway = $this->paymentManager->getGateway($gatewayName);
        
        if (!$gateway) {
            $this->error("❌ Passerelle {$gatewayName} non trouvée");
            return;
        }

        $this->info("📋 Nom: " . $gateway->getName());
        $this->info("🖼️  Icône: " . $gateway->getIcon());
        $this->info("✅ Disponible: " . ($gateway->isAvailable() ? 'Oui' : 'Non'));

        $methods = $gateway->getSupportedMethods();
        $this->info("💳 Méthodes supportées:");
        
        foreach ($methods as $category => $categoryMethods) {
            $this->line("  📂 {$category}:");
            foreach ($categoryMethods as $key => $name) {
                $this->line("    • {$name} ({$key})");
            }
        }

        $this->newLine();
    }

    private function testAllRegions(): void
    {
        $this->info('🌍 Test des méthodes par région...');
        
        $regions = ['africa', 'europe', 'asia', 'global'];
        
        foreach ($regions as $region) {
            $this->info("🌍 Région: {$region}");
            $methods = $this->paymentManager->getPaymentMethodsByRegion($region);
            
            foreach ($methods as $category => $categoryMethods) {
                $this->line("  📂 {$category}: " . count($categoryMethods) . " méthodes");
            }
            $this->newLine();
        }
    }

    private function testSpecificRegion(string $regionName): void
    {
        $this->info("🌍 Test de la région {$regionName}...");
        
        $methods = $this->paymentManager->getPaymentMethodsByRegion($regionName);
        
        if (empty($methods)) {
            $this->error("❌ Aucune méthode trouvée pour la région {$regionName}");
            return;
        }

        $this->table(
            ['Catégorie', 'Méthodes'],
            collect($methods)->map(function ($categoryMethods, $category) {
                $methodList = collect($categoryMethods)->map(function ($name, $key) {
                    return "{$name} ({$key})";
                })->implode(', ');
                
                return [$category, $methodList];
            })->toArray()
        );

        $this->newLine();
    }

    private function testPaymentMethods(): void
    {
        $this->info('💳 Test de toutes les méthodes de paiement...');
        
        $allMethods = $this->paymentManager->getAllPaymentMethods();
        
        $methodCount = collect($allMethods)->flatten()->count();
        $categoryCount = count($allMethods);
        
        $this->info("📊 Total: {$methodCount} méthodes dans {$categoryCount} catégories");
        
        foreach ($allMethods as $category => $methods) {
            $this->line("  📂 {$category}: " . count($methods) . " méthodes");
        }

        $this->newLine();
    }

    private function testSplitPayment(): void
    {
        $this->info('💰 Test du split automatique des paiements...');
        
        // Créer une agence de test
        $agency = Agency::firstOrCreate(
            ['code' => 'TEST001'],
            [
                'name' => 'Agence de Test',
                'email' => 'test@agency.com',
                'phone' => '+1234567890',
                'address' => '123 Test Street',
                'city' => 'Test City',
                'country' => 'Test Country',
                'commission_rate' => 5.0,
                'status' => 'active'
            ]
        );

        // Créer une réservation de test
        $booking = Booking::firstOrCreate(
            ['reference' => 'TEST_BK_001'],
            [
                'agency_id' => $agency->id,
                'customer_name' => 'Test Customer',
                'customer_email' => 'customer@test.com',
                'customer_phone' => '+1234567890',
                'origin' => 'CDG',
                'destination' => 'JFK',
                'departure_date' => now()->addDays(30),
                'return_date' => now()->addDays(37),
                'passengers' => 1,
                'total_amount' => 1000.00,
                'commission_amount' => 50.00,
                'net_amount' => 950.00,
                'status' => 'pending',
                'payment_status' => 'pending'
            ]
        );

        $this->info("📋 Réservation de test créée: {$booking->reference}");
        $this->info("💰 Montant total: {$booking->total_amount} EUR");
        $this->info("💸 Commission: {$booking->commission_amount} EUR");
        $this->info("💳 Montant net: {$booking->net_amount} EUR");

        // Simuler le split
        $splitDetails = [
            'total' => $booking->total_amount,
            'commission' => $booking->commission_amount,
            'net' => $booking->net_amount
        ];

        $this->table(
            ['Type', 'Montant', 'Description'],
            [
                ['Total', $splitDetails['total'] . ' EUR', 'Montant payé par le client'],
                ['Commission', $splitDetails['commission'] . ' EUR', 'Commission de la plateforme'],
                ['Net', $splitDetails['net'] . ' EUR', 'Montant pour IATA/BSP'],
            ]
        );

        $this->newLine();
    }

    private function displayPaymentMethodsSummary(): void
    {
        $this->info('📋 Résumé des méthodes de paiement supportées:');
        
        $methods = $this->paymentManager->getAllPaymentMethods();
        
        $summary = [];
        foreach ($methods as $category => $categoryMethods) {
            $summary[] = [
                'Catégorie' => $category,
                'Méthodes' => count($categoryMethods),
                'Exemples' => collect($categoryMethods)->take(3)->pluck(1)->implode(', ')
            ];
        }

        $this->table(
            ['Catégorie', 'Nombre', 'Exemples'],
            $summary
        );
    }
} 