<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AgencyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $agencies = Agency::withCount('bookings')
                ->withSum('bookings', 'total_amount')
                ->withSum('bookings', 'commission_amount')
                ->when($request->search, function($query, $search) {
                    $query->where(function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                })
                ->when($request->status, function($query, $status) {
                    $query->where('status', $status);
                })
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 15);
            
            return response()->json([
                'success' => true,
                'data' => $agencies->items(),
                'pagination' => [
                    'current_page' => $agencies->currentPage(),
                    'last_page' => $agencies->lastPage(),
                    'per_page' => $agencies->perPage(),
                    'total' => $agencies->total()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération des agences'
            ], 500);
        }
    }
    
    public function show(int $id): JsonResponse
    {
        try {
            $agency = Agency::with(['bookings' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }, 'bookings.payments'])
            ->withCount('bookings')
            ->withSum('bookings', 'total_amount')
            ->withSum('bookings', 'commission_amount')
            ->findOrFail($id);
            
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
                    'commission_rate' => $agency->commission_rate,
                    'status' => $agency->status,
                    'iata_number' => $agency->iata_number,
                    'bsp_number' => $agency->bsp_number,
                    'payment_config' => $agency->payment_config,
                    'gds_config' => $agency->gds_config,
                    'created_at' => $agency->created_at,
                    'updated_at' => $agency->updated_at,
                    'stats' => [
                        'total_bookings' => $agency->bookings_count,
                        'total_sales' => $agency->bookings_sum_total_amount,
                        'total_commissions' => $agency->bookings_sum_commission_amount
                    ],
                    'recent_bookings' => $agency->bookings->map(function($booking) {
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
                'error' => 'Agence non trouvée'
            ], 404);
        }
    }
    
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:agencies',
                'email' => 'required|email|unique:agencies',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
                'city' => 'required|string|max:100',
                'country' => 'required|string|max:100',
                'commission_rate' => 'required|numeric|min:0|max:100',
                'iata_number' => 'nullable|string|max:50',
                'bsp_number' => 'nullable|string|max:50',
                'payment_config' => 'nullable|array',
                'gds_config' => 'nullable|array'
            ]);
            
            $agency = Agency::create($validated);
            
            return response()->json([
                'success' => true,
                'data' => $agency,
                'message' => 'Agence créée avec succès'
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la création de l\'agence'
            ], 500);
        }
    }
    
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $agency = Agency::findOrFail($id);
            
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:agencies,email,' . $id,
                'phone' => 'sometimes|string|max:20',
                'address' => 'sometimes|string',
                'city' => 'sometimes|string|max:100',
                'country' => 'sometimes|string|max:100',
                'commission_rate' => 'sometimes|numeric|min:0|max:100',
                'status' => 'sometimes|in:active,inactive,suspended',
                'iata_number' => 'nullable|string|max:50',
                'bsp_number' => 'nullable|string|max:50',
                'payment_config' => 'nullable|array',
                'gds_config' => 'nullable|array'
            ]);
            
            $agency->update($validated);
            
            return response()->json([
                'success' => true,
                'data' => $agency,
                'message' => 'Agence mise à jour avec succès'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la mise à jour de l\'agence'
            ], 500);
        }
    }
    
    public function destroy(int $id): JsonResponse
    {
        try {
            $agency = Agency::findOrFail($id);
            
            // Vérifier s'il y a des réservations actives
            $activeBookings = $agency->bookings()->where('status', '!=', 'cancelled')->count();
            if ($activeBookings > 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Impossible de supprimer l\'agence : elle a des réservations actives'
                ], 400);
            }
            
            $agency->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Agence supprimée avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la suppression de l\'agence'
            ], 500);
        }
    }
    
    public function bookings(int $id, Request $request): JsonResponse
    {
        try {
            $agency = Agency::findOrFail($id);
            
            $bookings = $agency->bookings()
                ->with('payments')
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
    
    public function payments(int $id, Request $request): JsonResponse
    {
        try {
            $agency = Agency::findOrFail($id);
            
            $payments = $agency->payments()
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
} 