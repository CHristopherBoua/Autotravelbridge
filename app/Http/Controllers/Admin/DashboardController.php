<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            // Statistiques générales
            $overview = [
                'total_agencies' => Agency::count(),
                'total_bookings' => Booking::count(),
                'total_payments' => Payment::count(),
                'active_agencies' => Agency::where('status', 'active')->count(),
            ];

            // Statistiques du mois en cours
            $currentMonth = Carbon::now()->startOfMonth();
            $monthStats = [
                'sales' => Booking::where('status', 'confirmed')
                    ->whereMonth('created_at', $currentMonth->month)
                    ->whereYear('created_at', $currentMonth->year)
                    ->sum('total_amount'),
                'commissions' => Payment::where('status', 'successful')
                    ->whereMonth('created_at', $currentMonth->month)
                    ->whereYear('created_at', $currentMonth->year)
                    ->sum('commission_amount'),
                'bookings' => Booking::whereMonth('created_at', $currentMonth->month)
                    ->whereYear('created_at', $currentMonth->year)
                    ->count(),
            ];

            // Évolution des ventes sur 7 jours
            $salesEvolution = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $sales = Booking::where('status', 'confirmed')
                    ->whereDate('created_at', $date)
                    ->sum('total_amount');
                
                $salesEvolution[] = [
                    'date' => $date->format('d/m'),
                    'sales' => $sales
                ];
            }

            // Top 5 des agences
            $topAgencies = Agency::withCount(['bookings' => function ($query) {
                    $query->where('status', 'confirmed');
                }])
                ->withSum(['bookings' => function ($query) {
                    $query->where('status', 'confirmed');
                }], 'total_amount')
                ->withSum(['payments' => function ($query) {
                    $query->where('status', 'successful');
                }], 'commission_amount')
                ->orderByDesc('bookings_sum_total_amount')
                ->limit(5)
                ->get()
                ->map(function ($agency) {
                    return [
                        'name' => $agency->name,
                        'bookings_count' => $agency->bookings_count,
                        'total_sales' => $agency->bookings_sum_total_amount ?? 0,
                        'total_commissions' => $agency->payments_sum_commission_amount ?? 0,
                    ];
                });

            // Réservations récentes
            $recentBookings = Booking::with(['agency', 'customer'])
                ->orderByDesc('created_at')
                ->limit(10)
                ->get()
                ->map(function ($booking) {
                    return [
                        'reference' => $booking->reference,
                        'customer_name' => $booking->customer->name ?? 'N/A',
                        'customer_email' => $booking->customer->email ?? 'N/A',
                        'agency_name' => $booking->agency->name ?? 'N/A',
                        'total_amount' => $booking->total_amount,
                        'status' => $booking->status,
                        'payment_status' => $booking->payment_status,
                        'created_at' => $booking->created_at->format('d/m/Y H:i'),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'overview' => $overview,
                    'month' => $monthStats,
                    'sales_evolution' => $salesEvolution,
                    'top_agencies' => $topAgencies,
                    'recent_bookings' => $recentBookings,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du chargement du dashboard: ' . $e->getMessage()
            ], 500);
        }
    }
} 