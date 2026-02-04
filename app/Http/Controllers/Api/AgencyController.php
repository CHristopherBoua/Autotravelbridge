<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AgencyController extends Controller
{
    public function dashboard(): JsonResponse
    {
        try {
            $agency = Auth::user()->agency;
            
            // Statistiques du jour
            $today = Carbon::today();
            $todayBookings = $agency->bookings()->whereDate('created_at', $today)->count();
            $todaySales = $agency->bookings()->whereDate('created_at', $today)->sum('total_amount');
            $todayCommissions = $agency->bookings()->whereDate('created_at', $today)->sum('commission_amount');
            
            // Statistiques du mois
            $monthStart = Carbon::now()->startOfMonth();
            $monthBookings = $agency->bookings()->where('created_at', '>=', $monthStart)->count();
            $monthSales = $agency->bookings()->where('created_at', '>=', $monthStart)->sum('total_amount');
            $monthCommissions = $agency->bookings()->where('created_at', '>=', $monthStart)->sum('commission_amount');
            
            // Réservations récentes
            $recentBookings = $agency->bookings()
                ->with('payments')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => [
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
                    'recent_bookings' => $recentBookings->map(function($booking) {
                        return [
                            'id' => $booking->id,
                            'reference' => $booking->reference,
                            'customer_name' => $booking->customer_name,
                            'total_amount' => $booking->total_amount,
                            'status' => $booking->status,
                            'payment_status' => $booking->payment_status,
                            'created_at' => $booking->created_at
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du chargement du dashboard'
            ], 500);
        }
    }

    public function bookings(Request $request): JsonResponse
    {
        try {
            $agency = Auth::user()->agency;
            
            $query = $agency->bookings()->with(['payments', 'gdsTransactions']);
            
            // Filtres
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->has('payment_status')) {
                $query->where('payment_status', $request->payment_status);
            }
            
            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            
            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            
            $bookings = $query->orderBy('created_at', 'desc')->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $bookings->map(function($booking) {
                    return [
                        'id' => $booking->id,
                        'reference' => $booking->reference,
                        'customer_name' => $booking->customer_name,
                        'customer_email' => $booking->customer_email,
                        'total_amount' => $booking->total_amount,
                        'commission_amount' => $booking->commission_amount,
                        'net_amount' => $booking->net_amount,
                        'status' => $booking->status,
                        'payment_status' => $booking->payment_status,
                        'pnr' => $booking->pnr,
                        'ticket_number' => $booking->ticket_number,
                        'booking_date' => $booking->booking_date,
                        'travel_date' => $booking->travel_date,
                        'created_at' => $booking->created_at
                    ];
                }),
                'pagination' => [
                    'current_page' => $bookings->currentPage(),
                    'last_page' => $bookings->lastPage(),
                    'per_page' => $bookings->perPage(),
                    'total' => $bookings->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des réservations'
            ], 500);
        }
    }

    public function showBooking(int $id): JsonResponse
    {
        try {
            $agency = Auth::user()->agency;
            $booking = $agency->bookings()
                ->with(['payments', 'gdsTransactions'])
                ->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $booking->id,
                    'reference' => $booking->reference,
                    'customer_name' => $booking->customer_name,
                    'customer_email' => $booking->customer_email,
                    'customer_phone' => $booking->customer_phone,
                    'passengers' => $booking->passengers,
                    'flight_details' => $booking->flight_details,
                    'total_amount' => $booking->total_amount,
                    'commission_amount' => $booking->commission_amount,
                    'net_amount' => $booking->net_amount,
                    'status' => $booking->status,
                    'payment_status' => $booking->payment_status,
                    'pnr' => $booking->pnr,
                    'ticket_number' => $booking->ticket_number,
                    'booking_date' => $booking->booking_date,
                    'travel_date' => $booking->travel_date,
                    'payments' => $booking->payments->map(function($payment) {
                        return [
                            'id' => $payment->id,
                            'payment_reference' => $payment->payment_reference,
                            'amount' => $payment->amount,
                            'status' => $payment->status,
                            'payment_method' => $payment->payment_method,
                            'transaction_id' => $payment->transaction_id,
                            'processed_at' => $payment->processed_at
                        ];
                    }),
                    'gds_transactions' => $booking->gdsTransactions->map(function($transaction) {
                        return [
                            'id' => $transaction->id,
                            'gds_provider' => $transaction->gds_provider,
                            'operation_type' => $transaction->operation_type,
                            'status' => $transaction->status,
                            'processed_at' => $transaction->processed_at
                        ];
                    })
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Réservation non trouvée'
            ], 404);
        }
    }

    public function payments(Request $request): JsonResponse
    {
        try {
            $agency = Auth::user()->agency;
            
            $query = $agency->payments()->with('booking');
            
            // Filtres
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            
            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            
            $payments = $query->orderBy('created_at', 'desc')->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $payments->map(function($payment) {
                    return [
                        'id' => $payment->id,
                        'payment_reference' => $payment->payment_reference,
                        'booking_reference' => $payment->booking->reference,
                        'amount' => $payment->amount,
                        'commission_amount' => $payment->commission_amount,
                        'net_amount' => $payment->net_amount,
                        'status' => $payment->status,
                        'payment_method' => $payment->payment_method,
                        'payment_provider' => $payment->payment_provider,
                        'transaction_id' => $payment->transaction_id,
                        'processed_at' => $payment->processed_at,
                        'created_at' => $payment->created_at
                    ];
                }),
                'pagination' => [
                    'current_page' => $payments->currentPage(),
                    'last_page' => $payments->lastPage(),
                    'per_page' => $payments->perPage(),
                    'total' => $payments->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des paiements'
            ], 500);
        }
    }

    public function salesReport(Request $request): JsonResponse
    {
        try {
            $agency = Auth::user()->agency;
            
            $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth());
            $dateTo = $request->get('date_to', Carbon::now()->endOfMonth());
            
            $bookings = $agency->bookings()
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->get();
            
            $totalSales = $bookings->sum('total_amount');
            $totalCommissions = $bookings->sum('commission_amount');
            $totalBookings = $bookings->count();
            $confirmedBookings = $bookings->where('status', 'confirmed')->count();
            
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
            
            return response()->json([
                'success' => true,
                'data' => [
                    'summary' => [
                        'total_sales' => $totalSales,
                        'total_commissions' => $totalCommissions,
                        'total_bookings' => $totalBookings,
                        'confirmed_bookings' => $confirmedBookings,
                        'confirmation_rate' => $totalBookings > 0 ? ($confirmedBookings / $totalBookings) * 100 : 0
                    ],
                    'daily_sales' => $dailySales
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport'
            ], 500);
        }
    }

    public function profile(): JsonResponse
    {
        try {
            $agency = Auth::user()->agency;
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $agency->id,
                    'name' => $agency->name,
                    'code' => $agency->code,
                    'email' => $agency->email,
                    'phone' => $agency->phone,
                    'address' => $agency->address,
                    'city' => $agency->city,
                    'country' => $agency->country,
                    'iata_number' => $agency->iata_number,
                    'bsp_number' => $agency->bsp_number,
                    'commission_rate' => $agency->commission_rate,
                    'status' => $agency->status,
                    'payment_config' => $agency->payment_config,
                    'gds_config' => $agency->gds_config
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération du profil'
            ], 500);
        }
    }
} 