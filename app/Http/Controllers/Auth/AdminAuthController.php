<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
                'remember' => 'boolean'
            ]);

            $admin = Admin::where('email', $validated['email'])
                         ->where('status', 'active')
                         ->first();

            if (!$admin || !Hash::check($validated['password'], $admin->password)) {
                throw ValidationException::withMessages([
                    'email' => ['Les identifiants fournis sont incorrects.'],
                ]);
            }

            // Mettre à jour la dernière connexion
            $admin->updateLastLogin();

            // Créer le token Sanctum
            $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

            return response()->json([
                'success' => true,
                'data' => [
                    'admin' => [
                        'id' => $admin->id,
                        'name' => $admin->name,
                        'email' => $admin->email,
                        'role' => $admin->role,
                        'role_label' => $admin->getRoleLabel(),
                        'permissions' => $admin->permissions
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer'
                ],
                'message' => 'Connexion réussie'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la connexion'
            ], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            // Révoquer le token actuel
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la déconnexion'
            ], 500);
        }
    }

    public function me(Request $request): JsonResponse
    {
        try {
            $admin = $request->user();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'role' => $admin->role,
                    'role_label' => $admin->getRoleLabel(),
                    'status' => $admin->status,
                    'status_badge' => $admin->getStatusBadge(),
                    'permissions' => $admin->permissions,
                    'last_login_at' => $admin->last_login_at,
                    'created_at' => $admin->created_at
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la récupération du profil'
            ], 500);
        }
    }

    public function changePassword(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => ['required', 'confirmed', Password::defaults()],
            ]);

            $admin = $request->user();

            if (!Hash::check($validated['current_password'], $admin->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Le mot de passe actuel est incorrect.'],
                ]);
            }

            $admin->update([
                'password' => Hash::make($validated['new_password'])
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe modifié avec succès'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du changement de mot de passe'
            ], 500);
        }
    }

    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:admins,email,' . $request->user()->id,
            ]);

            $admin = $request->user();
            $admin->update($validated);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'role' => $admin->role,
                    'role_label' => $admin->getRoleLabel(),
                    'status' => $admin->status,
                    'status_badge' => $admin->getStatusBadge(),
                    'permissions' => $admin->permissions,
                    'last_login_at' => $admin->last_login_at,
                    'created_at' => $admin->created_at
                ],
                'message' => 'Profil mis à jour avec succès'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la mise à jour du profil'
            ], 500);
        }
    }
} 