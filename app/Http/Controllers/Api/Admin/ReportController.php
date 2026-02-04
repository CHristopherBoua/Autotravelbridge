<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function global(Request $request): JsonResponse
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
            
            // Top 5 des agences
            $topAgencies = $bookings->groupBy('agency_id')
                ->map(function($agencyBookings) {
                    return [
                        'count' => $agencyBookings->count(),
                        'sales' => $agencyBookings->sum('total_amount'),
                        'commissions' => $agencyBookings->sum('commission_amount')
                    ];
                })
                ->sortByDesc('sales')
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
                    'top_destinations' => $topDestinations,
                    'top_agencies' => $topAgencies
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport global'
            ], 500);
        }
    }
    
    public function agencies(Request $request): JsonResponse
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
    
    public function payments(Request $request): JsonResponse
    {
        try {
            $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
            $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());
            
            $payments = Payment::whereBetween('created_at', [$dateFrom, $dateTo])->get();
            
            $totalAmount = $payments->sum('amount');
            $totalCommissions = $payments->sum('commission_amount');
            $totalPayments = $payments->count();
            $successfulPayments = $payments->where('status', 'successful')->count();
            
            // Paiements par provider
            $paymentsByProvider = $payments->groupBy('payment_provider')
                ->map(function($providerPayments) {
                    return [
                        'count' => $providerPayments->count(),
                        'amount' => $providerPayments->sum('amount'),
                        'success_rate' => $providerPayments->where('status', 'successful')->count() / $providerPayments->count() * 100
                    ];
                });
            
            // Paiements par méthode
            $paymentsByMethod = $payments->groupBy('payment_method')
                ->map(function($methodPayments) {
                    return [
                        'count' => $methodPayments->count(),
                        'amount' => $methodPayments->sum('amount')
                    ];
                });
            
            // Évolution des paiements par jour
            $dailyPayments = $payments->groupBy(function($payment) {
                return $payment->created_at->format('Y-m-d');
            })->map(function($dayPayments) {
                return [
                    'count' => $dayPayments->count(),
                    'amount' => $dayPayments->sum('amount'),
                    'commissions' => $dayPayments->sum('commission_amount')
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => [
                    'period' => [
                        'from' => $dateFrom,
                        'to' => $dateTo
                    ],
                    'summary' => [
                        'total_amount' => $totalAmount,
                        'total_commissions' => $totalCommissions,
                        'total_payments' => $totalPayments,
                        'successful_payments' => $successfulPayments,
                        'success_rate' => $totalPayments > 0 ? ($successfulPayments / $totalPayments) * 100 : 0
                    ],
                    'by_provider' => $paymentsByProvider,
                    'by_method' => $paymentsByMethod,
                    'daily_payments' => $dailyPayments
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport paiements'
            ], 500);
        }
    }
} 