<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agency;
use Illuminate\Support\Str;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        $agencies = [
            [
                'name' => 'Agence Voyages Plus',
                'code' => 'AG001',
                'email' => 'contact@agence-voyages-plus.com',
                'phone' => '+221338765432',
                'address' => '123 Avenue Léopold Sédar Senghor',
                'city' => 'Dakar',
                'country' => 'Sénégal',
                'iata_number' => '12345678',
                'bsp_number' => 'BSP001',
                'commission_rate' => 5.75,
                'status' => 'active',
                'api_key' => 'api_' . Str::random(32),
                'webhook_url' => 'https://agence-voyages-plus.com/webhooks',
                'payment_config' => [
                    'stripe_enabled' => true,
                    'flutterwave_enabled' => true,
                    'default_provider' => 'stripe'
                ],
                'gds_config' => [
                    'provider' => 'sabre',
                    'api_key' => 'sabre_test_key',
                    'environment' => 'test'
                ]
            ],
            [
                'name' => 'Travel Express',
                'code' => 'AG002',
                'email' => 'info@travel-express.com',
                'phone' => '+225272345678',
                'address' => '456 Boulevard de la Paix',
                'city' => 'Abidjan',
                'country' => 'Côte d\'Ivoire',
                'iata_number' => '87654321',
                'bsp_number' => 'BSP002',
                'commission_rate' => 6.25,
                'status' => 'active',
                'api_key' => 'api_' . Str::random(32),
                'webhook_url' => 'https://travel-express.com/webhooks',
                'payment_config' => [
                    'stripe_enabled' => true,
                    'flutterwave_enabled' => true,
                    'default_provider' => 'flutterwave'
                ],
                'gds_config' => [
                    'provider' => 'amadeus',
                    'api_key' => 'amadeus_test_key',
                    'environment' => 'test'
                ]
            ],
            [
                'name' => 'Aéro Voyages',
                'code' => 'AG003',
                'email' => 'reservations@aero-voyages.com',
                'phone' => '+237612345678',
                'address' => '789 Rue du Commerce',
                'city' => 'Douala',
                'country' => 'Cameroun',
                'iata_number' => '11223344',
                'bsp_number' => 'BSP003',
                'commission_rate' => 5.50,
                'status' => 'active',
                'api_key' => 'api_' . Str::random(32),
                'webhook_url' => 'https://aero-voyages.com/webhooks',
                'payment_config' => [
                    'stripe_enabled' => false,
                    'flutterwave_enabled' => true,
                    'paystack_enabled' => true,
                    'default_provider' => 'flutterwave'
                ],
                'gds_config' => [
                    'provider' => 'galileo',
                    'api_key' => 'galileo_test_key',
                    'environment' => 'test'
                ]
            ]
        ];

        foreach ($agencies as $agencyData) {
            Agency::create($agencyData);
        }
    }
} 