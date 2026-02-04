<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $bookings = Booking::with(['agency', 'payments'])
                ->when($request->agency_id, function($query, $agencyId) {
                    $query->where('agency_id', $agencyId);
                })
                ->when($request->status, function($query, $status) {
                    $query->where('status', $status);
                })
                ->when($request->payment_status, function($query, $status) {
                    $query->where('payment_status', $status);
                })
                ->when($request->date_from, function($query, $date) {
                    $query->whereDate('created_at', '>=', $date);
                })
                ->when($request->date_to, function($query, $date) {
                    $query->whereDate('created_at', '<=', $date);
                })
                ->when($request->search, function($query, $search) {
                    $query->where(function($q) use ($search) {
                        $q->where('reference', 'like', "%{$search}%")
                          ->orWhere('customer_name', 'like', "%{$search}%")
                          ->orWhere('customer_email', 'like', "%{$search}%");
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 15);
            
            return response()->json([
                'success' => true,
                'data' => $bookings->items(),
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
    
    public function show(int $id): JsonResponse
    {
        try {
            $booking = Booking::with(['agency', 'payments', 'gdsTransactions'])
                ->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $booking->id,
                    'reference' => $booking->reference,
                    'agency' => [
                        'id' => $booking->agency->id,
                        'name' => $booking->agency->name,
                        'code' => $booking->agency->code
                    ],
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
                    'created_at' => $booking->created_at,
                    'updated_at' => $booking->updated_at,
                    'payments' => $booking->payments->map(function($payment) {
                        return [
                            'id' => $payment->id,
                            'payment_reference' => $payment->payment_reference,
                            'amount' => $payment->amount,
                            'status' => $payment->status,
                            'payment_method' => $payment->payment_method,
                            'payment_provider' => $payment->payment_provider,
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
} 