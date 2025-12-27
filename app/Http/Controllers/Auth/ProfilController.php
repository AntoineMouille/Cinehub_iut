<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password as RulesPassword;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfilController {

    public function show(Request $request) {
        $user = $request->user();

        // Charger les commentaires et les films associés
        $user->load(['commentaires.film']);

        Log::info('Profile accessed', [
            'user_id' => $user->id,
            'ip' => $request->ip(),
            'timestamp' => now()->toISOString()
        ]);

        return view('profil.show', [
            'user' => $user,
        ]);
    }

    /**
     * Afficher le formulaire d'édition du profil
     */
    public function edit(Request $request): View {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Mettre à jour les informations du profil (nom, prénom et email)
     */
    public function update(Request $request): RedirectResponse {
        $user = $request->user();
        $originalEmail = $user->email;

        $validator = Validator::make($request->all(), [
            'nom' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-\.\']+$/u'],
            'prenom' => ['required', 'string', 'max:255', 'regex:/^[\pL\s\-\.\']+$/u'],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'nom.regex' => 'Le nom ne peut contenir que des lettres, espaces, tirets et apostrophes.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'prenom.regex' => 'Le prénom ne peut contenir que des lettres, espaces, tirets et apostrophes.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $validated = $validator->validated();

        $updateData = [];
        $changes = [];

        if ($validated['nom'] !== $user->nom) {
            $updateData['nom'] = $validated['nom'];
            $changes[] = 'nom';
        }

        if ($validated['prenom'] !== $user->prenom) {
            $updateData['prenom'] = $validated['prenom'];
            $changes[] = 'prénom';
        }

        if ($validated['email'] !== $user->email) {
            $updateData['email'] = $validated['email'];
            $updateData['email_verified_at'] = null; // Forcer la revérification
            $changes[] = 'adresse email';
        }

        if (empty($updateData)) {
            return redirect()->route('profil.show', ['id' => $user->id])->with(['alert.type' => "info", 'alert.message' => 'Aucune modification n\'a été apportée.']);
        }

        try {
            $user->update($updateData);

            Log::info('Profile updated', [
                'user_id' => $user->id,
                'changes' => $changes,
                'old_email' => $originalEmail,
                'new_email' => $user->email,
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString()
            ]);

            return redirect()->route('profil.show', ['id' => $user->id])
                ->with(['alert.type' => "success", 'alert.message' => 'Profil mis à jour avec succès.']);

        } catch (\Exception $e) {
            Log::error('Profil update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour. Veuillez réessayer.']);
        }
    }

    public function updatePassword(Request $request) {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                RulesPassword::defaults(),
            ],
        ], [
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'password.required' => 'Le champ mot de passe est obligatoire.',
            '*.required' => 'Le champ :attribute est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'Le mot de passe et la confirmation doivent être identiques.',
            'password.mixed' => 'Le mot de passe doit contenir des majuscules et des minuscules.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $validated = $validator->validated();

        try {
            if (!Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Le mot de passe actuel est incorrect.'],
                ]);
            }

            if (Hash::check($validated['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'password' => ['Le nouveau mot de passe doit être différent du mot de passe actuel.'],
                ]);
            }

            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            Log::info('Password updated', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString()
            ]);


            return redirect()->route('profil.show', ['id' => $user->id])
                ->with(['alert.type' => 'success', 'alert.message' => 'Mot de passe mis à jour avec succès.']);

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Password update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()
                ->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour du mot de passe.']);
        }
    }

    /**
     * Supprimer le compte utilisateur
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Validation du mot de passe pour confirmer la suppression
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'Veuillez confirmer votre mot de passe.',
            'password.current_password' => 'Le mot de passe est incorrect.',
        ]);

        $user = $request->user();

        try {
            // Log avant suppression
            Log::warning('Account deletion initiated', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString()
            ]);


            Auth::logout();

            $user->delete();

            // Invalider la session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with(['alert.type'=>'success', 'alert.message'=>'Votre compte a été supprimé avec succès.']);

        } catch (\Exception $e) {
            Log::error('Account deletion failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()->withErrors(['error' => 'Une erreur est survenue lors de la suppression du compte.']);
        }
    }
}
