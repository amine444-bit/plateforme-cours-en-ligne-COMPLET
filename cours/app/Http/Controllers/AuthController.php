<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/**
 * Diagramme de classes :
 *   Classe "formulaire"       : +id, +motdepasse, +messageErreur
 *                               +soumettre(), +afficherErreur(), +affichertableau()
 *   Classe "authentification" : +token, +nbmaxtent, +sessionactive
 *                               +vérifier(), +générer(), +incrémenter()
 *   Classe "baseDeDonnées"    : +vérifier(), +etourner(), +enregistrer()
 *
 * Diagramme cas d'utilisation : s'authentifier (<<include>> par toutes les actions)
 */
class AuthController extends Controller
{
    /** affichertableau() → afficher le formulaire de connexion */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * soumettre() + vérifier() + incrémenter() + générer()
     * Correspond au flux complet du diagramme de classes
     */
    public function login(Request $request)
    {
        // afficherErreur() si validation échoue
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // incrémenter() nbtentative si échec
        if (!$user || !Auth::attempt($request->only('email', 'password'))) {
            if ($user) {
                $user->increment('nbtentative');  // +incrémenter()
            }
            return back()->withErrors([
                'email' => 'Identifiants incorrects.',   // +messageErreur
            ])->withInput();
        }

        // Vérifier statut du compte
        if ($user->statu !== 'actif') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Ce compte est ' . $user->statu . '. Contactez l\'administrateur.',
            ]);
        }

        // Réinitialiser nbtentative après succès
        $user->update(['nbtentative' => 0]);

        // générer() la session
        $request->session()->regenerate();

        // Rediriger selon le rôle
        return match ($user->role) {
            'admin'       => redirect()->route('admin.index'),
            'enseignant'  => redirect()->route('cours.index'),
            default       => redirect()->route('etudiant.dashboard'),
        };
    }

    /** Déconnexion - détruire la session */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    /** Formulaire d'inscription d'un nouvel utilisateur */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /** Enregistrer un nouvel étudiant */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'etudiant',
            'statu'    => 'actif',
        ]);

        Auth::login($user);
        return redirect()->route('etudiant.dashboard')
            ->with('success', 'Compte créé avec succès. Bienvenue !');
    }
}
