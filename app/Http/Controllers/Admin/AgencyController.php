<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $agencies = Agency::withCount(['bookings' => function ($query) {
                    $query->where('status', 'confirmed');
                }])
                ->withSum(['bookings' => function ($query) {
                    $query->where('status', 'confirmed');
                }], 'total_amount')
                ->withSum(['payments' => function ($query) {
                    $query->where('status', 'successful');
                }], 'commission_amount')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $agencies->map(function ($agency) {
                    return [
                        'id' => $agency->id,
                        'name' => $agency->name,
                        'email' => $agency->email,
                        'code' => $agency->code,
                        'status' => $agency->status,
                        'bookings_count' => $agency->bookings_count,
                        'bookings_sum_total_amount' => $agency->bookings_sum_total_amount ?? 0,
                        'payments_sum_commission_amount' => $agency->payments_sum_commission_amount ?? 0,
                        'created_at' => $agency->created_at,
                        'last_login_at' => $agency->last_login_at
                    ];
                })
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du chargement des agences'
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $agency = Agency::with(['bookings', 'payments'])
                ->withCount(['bookings' => function ($query) {
                    $query->where('status', 'confirmed');
                }])
                ->withSum(['bookings' => function ($query) {
                    $query->where('status', 'confirmed');
                }], 'total_amount')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $agency->id,
                    'name' => $agency->name,
                    'email' => $agency->email,
                    'code' => $agency->code,
                    'status' => $agency->status,
                    'gds_config' => $agency->gds_config,
                    'commission_rate' => $agency->commission_rate,
                    'bookings_count' => $agency->bookings_count,
                    'bookings_sum_total_amount' => $agency->bookings_sum_total_amount ?? 0,
                    'created_at' => $agency->created_at,
                    'last_login_at' => $agency->last_login_at,
                    'bookings' => $agency->bookings->take(10)->map(function ($booking) {
                        return [
                            'id' => $booking->id,
                            'reference' => $booking->reference,
                            'customer_name' => $booking->customer_name,
                            'total_amount' => $booking->total_amount,
                            'status' => $booking->status,
                            'created_at' => $booking->created_at
                        ];
                    }),
                    'payments' => $agency->payments->take(10)->map(function ($payment) {
                        return [
                            'id' => $payment->id,
                            'payment_reference' => $payment->payment_reference,
                            'amount' => $payment->amount,
                            'status' => $payment->status,
                            'created_at' => $payment->created_at
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Agence non trouvée'
            ], 404);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:agencies,email,' . $id,
                'status' => 'sometimes|in:active,inactive,suspended',
                'commission_rate' => 'sometimes|numeric|min:0|max:100',
                'gds_config' => 'sometimes|array'
            ]);

            $agency = Agency::findOrFail($id);
            $agency->update($validated);

            return response()->json([
                'success' => true,
                'data' => $agency,
                'message' => 'Agence mise à jour avec succès'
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
            $agency = Agency::findOrFail($id);
            $agency->delete();

            return response()->json([
                'success' => true,
                'message' => 'Agence supprimée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la suppression'
            ], 500);
        }
    }
} 