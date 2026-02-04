<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoTravel Bridge - Gestion des Réservations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg">
        <div class="flex items-center justify-center h-16 bg-red-600">
            <div class="flex items-center">
                <i class="fas fa-plane text-white text-2xl mr-3"></i>
                <span class="text-white font-bold text-lg">AutoTravel Bridge</span>
            </div>
        </div>
        
        <nav class="mt-8">
            <div class="px-4 space-y-2">
                <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="/admin/agencies" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-building mr-3"></i>
                    <span>Agences</span>
                </a>
                
                <a href="/admin/bookings" class="flex items-center px-4 py-3 text-red-600 bg-red-50 border-r-4 border-red-600 rounded-r-lg">
                    <i class="fas fa-calendar-check mr-3"></i>
                    <span class="font-medium">Réservations</span>
                </a>
                
                <a href="/admin/payments" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-credit-card mr-3"></i>
                    <span>Paiements</span>
                </a>
                
                <a href="/admin/reports" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-chart-bar mr-3"></i>
                    <span>Rapports</span>
                </a>
                
                <a href="/admin/settings" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Paramètres</span>
                </a>
            </div>
        </nav>
        
        <!-- Logout -->
        <div class="absolute bottom-0 w-full p-4">
            <button onclick="logout()" class="w-full flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                <i class="fas fa-sign-out-alt mr-3"></i>
                <span>Déconnexion</span>
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Gestion des Réservations</h1>
                    <p class="text-gray-600">Suivre et gérer toutes les réservations</p>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="p-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Liste des Réservations</h3>
                </div>
                <div class="p-6">
                    <div class="text-center py-12">
                        <i class="fas fa-calendar-check text-gray-400 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Page en cours de développement</h3>
                        <p class="text-gray-500">La gestion des réservations sera bientôt disponible</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Vérifier l'authentification
        document.addEventListener('DOMContentLoaded', function() {
            const token = localStorage.getItem('admin_token');
            if (!token) {
                window.location.href = '/admin/login';
                return;
            }
        });

        function logout() {
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_user');
            window.location.href = '/admin/login';
        }
    </script>
</body>
</html> 