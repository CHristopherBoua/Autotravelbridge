<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👨‍💼 Création des administrateurs...');

        // Super administrateur
        Admin::firstOrCreate(
            ['email' => 'admin@autotravelbridge.com'],
            [
                'name' => 'Super Administrateur',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'status' => 'active',
                'permissions' => [
                    'dashboard.view',
                    'agencies.view',
                    'agencies.create',
                    'agencies.edit',
                    'agencies.delete',
                    'bookings.view',
                    'bookings.edit',
                    'payments.view',
                    'payments.edit',
                    'reports.view',
                    'reports.export',
                    'admins.view',
                    'admins.create',
                    'admins.edit',
                    'admins.delete',
                    'settings.view',
                    'settings.edit'
                ]
            ]
        );

        // Administrateur standard
        Admin::firstOrCreate(
            ['email' => 'manager@autotravelbridge.com'],
            [
                'name' => 'Manager Opérationnel',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'permissions' => [
                    'dashboard.view',
                    'agencies.view',
                    'agencies.edit',
                    'bookings.view',
                    'bookings.edit',
                    'payments.view',
                    'reports.view',
                    'reports.export'
                ]
            ]
        );

        // Manager
        Admin::firstOrCreate(
            ['email' => 'supervisor@autotravelbridge.com'],
            [
                'name' => 'Superviseur',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'status' => 'active',
                'permissions' => [
                    'dashboard.view',
                    'agencies.view',
                    'bookings.view',
                    'payments.view',
                    'reports.view'
                ]
            ]
        );

        // Lecteur (viewer)
        Admin::firstOrCreate(
            ['email' => 'viewer@autotravelbridge.com'],
            [
                'name' => 'Lecteur',
                'password' => Hash::make('password123'),
                'role' => 'viewer',
                'status' => 'active',
                'permissions' => [
                    'dashboard.view',
                    'agencies.view',
                    'bookings.view',
                    'payments.view',
                    'reports.view'
                ]
            ]
        );

        $this->command->info('✅ Administrateurs créés avec succès !');
        $this->command->info('📧 Comptes disponibles :');
        $this->command->info('   - Super Admin : admin@autotravelbridge.com / password123');
        $this->command->info('   - Manager : manager@autotravelbridge.com / password123');
        $this->command->info('   - Superviseur : supervisor@autotravelbridge.com / password123');
        $this->command->info('   - Lecteur : viewer@autotravelbridge.com / password123');
    }
} 