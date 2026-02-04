<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            // Statistiques globales
            $totalAgencies = Agency::count();
            $activeAgencies = Agency::where('status', 'active')->count();
            $totalBookings = Booking::count();
            $totalSales = Booking::sum('total_amount');
            $totalCommissions = Booking::sum('commission_amount');
            
            // Statistiques du jour
            $today = Carbon::today();
            $todayBookings = Booking::whereDate('created_at', $today)->count();
            $todaySales = Booking::whereDate('created_at', $today)->sum('total_amount');
            $todayCommissions = Booking::whereDate('created_at', $today)->sum('commission_amount');
            
            // Statistiques du mois
            $monthStart = Carbon::now()->startOfMonth();
            $monthBookings = Booking::where('created_at', '>=', $monthStart)->count();
            $monthSales = Booking::where('created_at', '>=', $monthStart)->sum('total_amount');
            $monthCommissions = Booking::where('created_at', '>=', $monthStart)->sum('commission_amount');
            
            // Top 10 des agences par performance
            $topAgencies = Agency::withCount(['bookings' => function($query) use ($monthStart) {
                $query->where('created_at', '>=', $monthStart);
            }])
            ->withSum(['bookings' => function($query) use ($monthStart) {
                $query->where('created_at', '>=', $monthStart);
            }], 'total_amount')
            ->orderBy('bookings_sum_total_amount', 'desc')
            ->limit(10)
            ->get();
            
            // Réservations récentes (toutes agences)
            $recentBookings = Booking::with(['agency', 'payments'])
                ->orderBy('created_at', 'desc')
                ->limit(15)
                ->get();
            
            // Évolution des ventes (7 derniers jours)
            $salesEvolution = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $daySales = Booking::whereDate('created_at', $date)->sum('total_amount');
                $dayBookings = Booking::whereDate('created_at', $date)->count();
                
                $salesEvolution[] = [
                    'date' => $date->format('Y-m-d'),
                    'sales' => $daySales,
                    'bookings' => $dayBookings
                ];
            }
            
            // Statistiques par statut de réservation
            $bookingStatuses = Booking::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();
            
            // Statistiques par statut de paiement
            $paymentStatuses = Payment::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'overview' => [
                        'total_agencies' => $totalAgencies,
                        'active_agencies' => $activeAgencies,
                        'total_bookings' => $totalBookings,
                        'total_sales' => $totalSales,
                        'total_commissions' => $totalCommissions
                    ],
                    'today' => [
                        'bookings' => $todayBookings,
                        'sales' => $todaySales,
                        'commissions' => $todayCommissions
                    ],
                    'month' => [
                        'bookings' => $monthBookings,
                        'sales' => $monthSales,
                        'commissions' => $monthCommissions
                    ],
                    'top_agencies' => $topAgencies->map(function($agency) {
                        return [
                            'id' => $agency->id,
                            'name' => $agency->name,
                            'code' => $agency->code,
                            'bookings_count' => $agency->bookings_count,
                            'total_sales' => $agency->bookings_sum_total_amount,
                            'status' => $agency->status
                        ];
                    }),
                    'recent_bookings' => $recentBookings->map(function($booking) {
                        return [
                            'id' => $booking->id,
                            'reference' => $booking->reference,
                            'agency_name' => $booking->agency->name,
                            'customer_name' => $booking->customer_name,
                            'total_amount' => $booking->total_amount,
                            'status' => $booking->status,
                            'payment_status' => $booking->payment_status,
                            'created_at' => $booking->created_at
                        ];
                    }),
                    'sales_evolution' => $salesEvolution,
                    'booking_statuses' => $bookingStatuses,
                    'payment_statuses' => $paymentStatuses
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du chargement du dashboard admin'
            ], 500);
        }
    }
    
    public function agenciesReport(Request $request): JsonResponse
    {
        try {
            $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
            $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());
            
            $agencies = Agency::withCount(['bookings' => function($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom, $dateTo]);
            }])
            ->withSum(['bookings' => function($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom, $dateTo]);
            }], 'total_amount')
            ->withSum(['bookings' => function($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('created_at', [$dateFrom, $dateTo]);
            }], 'commission_amount')
            ->orderBy('bookings_sum_total_amount', 'desc')
            ->get();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'period' => [
                        'from' => $dateFrom,
                        'to' => $dateTo
                    ],
                    'agencies' => $agencies->map(function($agency) {
                        return [
                            'id' => $agency->id,
                            'name' => $agency->name,
                            'code' => $agency->code,
                            'email' => $agency->email,
                            'status' => $agency->status,
                            'bookings_count' => $agency->bookings_count,
                            'total_sales' => $agency->bookings_sum_total_amount,
                            'total_commissions' => $agency->bookings_sum_commission_amount,
                            'created_at' => $agency->created_at
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport agences'
            ], 500);
        }
    }
    
    public function globalReport(Request $request): JsonResponse
    {
        try {
            $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
            $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());
            
            $bookings = Booking::whereBetween('created_at', [$dateFrom, $dateTo])->get();
            
            $totalSales = $bookings->sum('total_amount');
            $totalCommissions = $bookings->sum('commission_amount');
            $totalBookings = $bookings->count();
            $confirmedBookings = $bookings->where('status', 'confirmed')->count();
            $paidBookings = $bookings->where('payment_status', 'paid')->count();
            
            // Ventes par jour
            $dailySales = $bookings->groupBy(function($booking) {
                return $booking->created_at->format('Y-m-d');
            })->map(function($dayBookings) {
                return [
                    'sales' => $dayBookings->sum('total_amount'),
                    'commissions' => $dayBookings->sum('commission_amount'),
                    'bookings' => $dayBookings->count()
                ];
            });
            
            // Top 5 des destinations
            $topDestinations = $bookings->groupBy('destination')
                ->map(function($destBookings) {
                    return $destBookings->count();
                })
                ->sortDesc()
                ->take(5);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'period' => [
                        'from' => $dateFrom,
                        'to' => $dateTo
                    ],
                    'summary' => [
                        'total_sales' => $totalSales,
                        'total_commissions' => $totalCommissions,
                        'total_bookings' => $totalBookings,
                        'confirmed_bookings' => $confirmedBookings,
                        'paid_bookings' => $paidBookings,
                        'confirmation_rate' => $totalBookings > 0 ? ($confirmedBookings / $totalBookings) * 100 : 0,
                        'payment_rate' => $totalBookings > 0 ? ($paidBookings / $totalBookings) * 100 : 0
                    ],
                    'daily_sales' => $dailySales,
                    'top_destinations' => $topDestinations
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport global'
            ], 500);
        }
    }
} 