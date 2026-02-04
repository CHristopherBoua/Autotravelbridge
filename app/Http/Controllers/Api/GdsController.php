<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GdsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class GdsController extends Controller
{
    public function __construct(
        private GdsService $gdsService
    ) {}

    public function search(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'origin' => 'required|string|size:3',
                'destination' => 'required|string|size:3',
                'departure_date' => 'required|date|after:today',
                'return_date' => 'nullable|date|after:departure_date',
                'passengers' => 'required|array',
                'passengers.adults' => 'required|integer|min:1',
                'passengers.children' => 'nullable|integer|min:0',
                'passengers.infants' => 'nullable|integer|min:0',
                'class' => 'nullable|string|in:economy,business,first',
                'provider' => 'nullable|string|in:sabre,amadeus,galileo'
            ]);

            $searchCriteria = array_merge($validated, [
                'provider' => $validated['provider'] ?? 'sabre'
            ]);

            $result = $this->gdsService->searchFlights($searchCriteria);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => $result['data'],
                    'provider' => $result['provider']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ], 400);
            }

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la recherche'
            ], 500);
        }
    }

    public function availability(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'origin' => 'required|string|size:3',
                'destination' => 'required|string|size:3',
                'date' => 'required|date|after:today',
                'provider' => 'nullable|string|in:sabre,amadeus,galileo'
            ]);

            $availabilityCriteria = array_merge($validated, [
                'provider' => $validated['provider'] ?? 'sabre'
            ]);

            $result = $this->gdsService->checkAvailability($availabilityCriteria);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => $result['data'],
                    'provider' => $result['provider']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ], 400);
            }

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la vérification de disponibilité'
            ], 500);
        }
    }

    public function createBooking(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'flight_details' => 'required|array',
                'flight_details.flight_number' => 'required|string',
                'flight_details.departure' => 'required|string|size:3',
                'flight_details.arrival' => 'required|string|size:3',
                'flight_details.departure_time' => 'required|date',
                'flight_details.arrival_time' => 'required|date',
                'passengers' => 'required|array',
                'passengers.*.type' => 'required|string|in:adult,child,infant',
                'passengers.*.first_name' => 'required|string',
                'passengers.*.last_name' => 'required|string',
                'passengers.*.birth_date' => 'required|date',
                'passengers.*.passport_number' => 'nullable|string',
                'provider' => 'nullable|string|in:sabre,amadeus,galileo'
            ]);

            $bookingData = array_merge($validated, [
                'provider' => $validated['provider'] ?? 'sabre'
            ]);

            $result = $this->gdsService->createBookingFromData($bookingData);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => $result['data'],
                    'pnr' => $result['pnr'] ?? null
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ], 400);
            }

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la création de la réservation GDS'
            ], 500);
        }
    }
} 