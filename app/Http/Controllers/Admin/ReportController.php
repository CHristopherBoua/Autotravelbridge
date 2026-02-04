<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function global(Request $request): JsonResponse
    {
        try {
            // Période de rapport
            $period = $request->get('period', 'month');
            $startDate = $this->getStartDate($period);
            $endDate = now();

            // Statistiques générales
            $summary = [
                'total_sales' => Booking::where('status', 'confirmed')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->sum('total_amount'),
                'total_commissions' => Payment::where('status', 'successful')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->sum('commission_amount'),
                'total_bookings' => Booking::whereBetween('created_at', [$startDate, $endDate])->count(),
                'confirmed_bookings' => Booking::where('status', 'confirmed')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count(),
                'successful_payments' => Payment::where('status', 'successful')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count()
            ];

            // Calcul des taux
            $summary['confirmation_rate'] = $summary['total_bookings'] > 0 
                ? ($summary['confirmed_bookings'] / $summary['total_bookings']) * 100 
                : 0;
            
            $summary['payment_rate'] = $summary['total_bookings'] > 0 
                ? ($summary['successful_payments'] / $summary['total_bookings']) * 100 
                : 0;

            // Top destinations (simulation)
            $topDestinations = [
                'Paris - Dakar' => 45,
                'Lyon - Abidjan' => 32,
                'Marseille - Douala' => 28,
                'Toulouse - Bamako' => 25,
                'Nice - Cotonou' => 22
            ];

            // Évolution des ventes (7 derniers jours)
            $salesEvolution = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $sales = Booking::where('status', 'confirmed')
                    ->whereDate('created_at', $date)
                    ->sum('total_amount');
                
                $salesEvolution[] = [
                    'date' => $date->format('Y-m-d'),
                    'sales' => $sales
                ];
            }

            // Top agences
            $topAgencies = Agency::withCount(['bookings' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'confirmed')
                          ->whereBetween('created_at', [$startDate, $endDate]);
                }])
                ->withSum(['bookings' => function ($query) use ($startDate, $endDate) {
                    $query->where('status', 'confirmed')
                          ->whereBetween('created_at', [$startDate, $endDate]);
                }], 'total_amount')
                ->orderByDesc('bookings_sum_total_amount')
                ->limit(5)
                ->get()
                ->map(function ($agency) {
                    return [
                        'id' => $agency->id,
                        'name' => $agency->name,
                        'code' => $agency->code,
                        'bookings_count' => $agency->bookings_count,
                        'total_sales' => $agency->bookings_sum_total_amount ?? 0
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'period' => $period,
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'summary' => $summary,
                    'top_destinations' => $topDestinations,
                    'sales_evolution' => $salesEvolution,
                    'top_agencies' => $topAgencies
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport'
            ], 500);
        }
    }

    public function agency(int $agencyId, Request $request): JsonResponse
    {
        try {
            $agency = Agency::findOrFail($agencyId);
            $period = $request->get('period', 'month');
            $startDate = $this->getStartDate($period);
            $endDate = now();

            // Statistiques de l'agence
            $bookings = $agency->bookings()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            $payments = $agency->payments()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->get();

            $summary = [
                'total_bookings' => $bookings->count(),
                'confirmed_bookings' => $bookings->where('status', 'confirmed')->count(),
                'total_sales' => $bookings->where('status', 'confirmed')->sum('total_amount'),
                'total_commissions' => $payments->where('status', 'successful')->sum('commission_amount'),
                'successful_payments' => $payments->where('status', 'successful')->count()
            ];

            $summary['confirmation_rate'] = $summary['total_bookings'] > 0 
                ? ($summary['confirmed_bookings'] / $summary['total_bookings']) * 100 
                : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'agency' => [
                        'id' => $agency->id,
                        'name' => $agency->name,
                        'code' => $agency->code,
                        'email' => $agency->email
                    ],
                    'period' => $period,
                    'summary' => $summary,
                    'recent_bookings' => $bookings->take(10)->map(function ($booking) {
                        return [
                            'id' => $booking->id,
                            'reference' => $booking->reference,
                            'customer_name' => $booking->customer_name,
                            'total_amount' => $booking->total_amount,
                            'status' => $booking->status,
                            'created_at' => $booking->created_at
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la génération du rapport agence'
            ], 500);
        }
    }

    private function getStartDate(string $period): Carbon
    {
        return match($period) {
            'week' => Carbon::now()->subWeek(),
            'month' => Carbon::now()->subMonth(),
            'quarter' => Carbon::now()->subQuarter(),
            'year' => Carbon::now()->subYear(),
            default => Carbon::now()->subMonth()
        };
    }
} 