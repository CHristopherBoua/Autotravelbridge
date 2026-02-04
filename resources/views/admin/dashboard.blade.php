<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoTravel Bridge - Dashboard Administration</title>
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
                <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-red-600 bg-red-50 border-r-4 border-red-600 rounded-r-lg">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="/admin/agencies" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-building mr-3"></i>
                    <span>Agences</span>
                </a>
                
                <a href="/admin/bookings" class="flex items-center px-4 py-3 text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="fas fa-calendar-check mr-3"></i>
                    <span>Réservations</span>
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
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-gray-600">Vue d'ensemble de la plateforme</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <i class="fas fa-user-circle text-gray-400 text-xl mr-2"></i>
                        <span class="text-gray-700" id="adminName">Administrateur</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-building text-blue-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Agences</p>
                            <p class="text-2xl font-bold text-gray-900" id="agenciesCount">0</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Réservations</p>
                            <p class="text-2xl font-bold text-gray-900" id="bookingsCount">0</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-credit-card text-yellow-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Paiements</p>
                            <p class="text-2xl font-bold text-gray-900" id="paymentsCount">0</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-euro-sign text-purple-600 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">CA Total</p>
                            <p class="text-2xl font-bold text-gray-900" id="totalRevenue">€0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Réservations Récentes</h3>
                    </div>
                    <div class="p-6">
                        <div id="recentBookings" class="space-y-4">
                            <div class="flex items-center justify-center py-8">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-gray-500">Chargement...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Paiements Récents</h3>
                    </div>
                    <div class="p-6">
                        <div id="recentPayments" class="space-y-4">
                            <div class="flex items-center justify-center py-8">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-gray-500">Chargement...</p>
                                </div>
                            </div>
                        </div>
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

            // Charger les données du dashboard
            loadDashboardData();
        });

        async function loadDashboardData() {
            try {
                const token = localStorage.getItem('admin_token');
                const response = await fetch('/admin/api/dashboard', {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    updateDashboardStats(data);
                    updateRecentBookings(data.recent_bookings || []);
                    updateRecentPayments(data.recent_payments || []);
                } else {
                    console.error('Erreur lors du chargement des données');
                }
            } catch (error) {
                console.error('Erreur:', error);
            }
        }

        function updateDashboardStats(data) {
            document.getElementById('agenciesCount').textContent = data.agencies_count || 0;
            document.getElementById('bookingsCount').textContent = data.bookings_count || 0;
            document.getElementById('paymentsCount').textContent = data.payments_count || 0;
            document.getElementById('totalRevenue').textContent = `€${(data.total_revenue || 0).toLocaleString()}`;
        }

        function updateRecentBookings(bookings) {
            const container = document.getElementById('recentBookings');
            if (bookings.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">Aucune réservation récente</p>';
                return;
            }

            container.innerHTML = bookings.map(booking => `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">${booking.reference}</p>
                        <p class="text-sm text-gray-600">${booking.agency_name}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-gray-900">€${booking.total_amount}</p>
                        <p class="text-sm text-gray-600">${booking.status}</p>
                    </div>
                </div>
            `).join('');
        }

        function updateRecentPayments(payments) {
            const container = document.getElementById('recentPayments');
            if (payments.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">Aucun paiement récent</p>';
                return;
            }

            container.innerHTML = payments.map(payment => `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">${payment.reference}</p>
                        <p class="text-sm text-gray-600">${payment.gateway}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-gray-900">€${payment.amount}</p>
                        <p class="text-sm text-gray-600">${payment.status}</p>
                    </div>
                </div>
            `).join('');
        }

        function logout() {
            localStorage.removeItem('admin_token');
            localStorage.removeItem('admin_user');
            window.location.href = '/admin/login';
        }
    </script>
</body>
</html> 