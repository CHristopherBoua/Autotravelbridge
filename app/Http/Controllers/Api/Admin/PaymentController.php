<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $payments = Payment::with(['agency', 'booking'])
                ->when($request->agency_id, function($query, $agencyId) {
                    $query->where('agency_id', $agencyId);
                })
                ->when($request->status, function($query, $status) {
                    $query->where('status', $status);
                })
                ->when($request->provider, function($query, $provider) {
                    $query->where('payment_provider', $provider);
                })
                ->when($request->date_from, function($query, $date) {
                    $query->whereDate('created_at', '>=', $date);
                })
                ->when($request->date_to, function($query, $date) {
                    $query->whereDate('created_at', '<=', $date);
                })
                ->when($request->search, function($query, $search) {
                    $query->where(function($q) use ($search) {
                        $q->where('payment_reference', 'like', "%{$search}%")
                          ->orWhere('transaction_id', 'like', "%{$search}%");
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 15);
            
            return response()->json([
                'success' => true,
                'data' => $payments->items(),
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
    
    public function show(int $id): JsonResponse
    {
        try {
            $payment = Payment::with(['agency', 'booking'])
                ->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $payment->id,
                    'payment_reference' => $payment->payment_reference,
                    'agency' => [
                        'id' => $payment->agency->id,
                        'name' => $payment->agency->name,
                        'code' => $payment->agency->code
                    ],
                    'booking' => [
                        'id' => $payment->booking->id,
                        'reference' => $payment->booking->reference,
                        'customer_name' => $payment->booking->customer_name
                    ],
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'payment_method' => $payment->payment_method,
                    'payment_provider' => $payment->payment_provider,
                    'commission_amount' => $payment->commission_amount,
                    'net_amount' => $payment->net_amount,
                    'status' => $payment->status,
                    'transaction_id' => $payment->transaction_id,
                    'gateway_response' => $payment->gateway_response,
                    'split_details' => $payment->split_details,
                    'processed_at' => $payment->processed_at,
                    'created_at' => $payment->created_at,
                    'updated_at' => $payment->updated_at
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Paiement non trouvé'
            ], 404);
        }
    }
} 