<?php

namespace App\Http\Controllers\Admin;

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
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $payments->map(function ($payment) {
                    return [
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
                        'split_details' => $payment->split_details,
                        'processed_at' => $payment->processed_at,
                        'created_at' => $payment->created_at
                    ];
                })
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du chargement des paiements'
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
                        'code' => $payment->agency->code,
                        'email' => $payment->agency->email
                    ],
                    'booking' => [
                        'id' => $payment->booking->id,
                        'reference' => $payment->booking->reference,
                        'customer_name' => $payment->booking->customer_name,
                        'customer_email' => $payment->booking->customer_email,
                        'total_amount' => $payment->booking->total_amount
                    ],
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'payment_method' => $payment->payment_method,
                    'payment_provider' => $payment->payment_provider,
                    'commission_amount' => $payment->commission_amount,
                    'net_amount' => $payment->net_amount,
                    'status' => $payment->status,
                    'transaction_id' => $payment->transaction_id,
                    'split_details' => $payment->split_details,
                    'gateway_response' => $payment->gateway_response,
                    'processed_at' => $payment->processed_at,
                    'created_at' => $payment->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Paiement non trouvé'
            ], 404);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => 'sometimes|in:pending,successful,failed,refunded',
                'transaction_id' => 'sometimes|string',
                'gateway_response' => 'sometimes|array'
            ]);

            $payment = Payment::findOrFail($id);
            $payment->update($validated);

            return response()->json([
                'success' => true,
                'data' => $payment,
                'message' => 'Paiement mis à jour avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la mise à jour'
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $payment = Payment::findOrFail($id);
            $payment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Paiement supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la suppression'
            ], 500);
        }
    }
} 