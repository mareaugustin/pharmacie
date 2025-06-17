<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use App\Models\Pharmacien;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenController extends Controller
{
    // Affiche le formulaire de connexion
    public function showLogin()
    {
        return view('authentification.connexion');
    }

    // Traite la connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required'
        ]);

        // Adaptation pour utiliser mot_de_passe au lieu de password
        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['mot_de_passe'], $user->mot_de_passe)) {
            Auth::login($user);
            $request->session()->regenerate();
            if ($user->role === 'pharmacien' && $user->pharmacien) {
                return redirect()->intended('/pharmacy');
            } elseif ($user->role === 'client'){
                return redirect()->intended('/pharmacy');
            }
        }
    }

    // Affiche le formulaire d'inscription
    public function showRegister()
    {
        return view('authentification.inscription');
    }

    // Traite l'inscription
    public function register(Request $request)
    {
        // 1. Validation des données
        $validatedData = $request->validate([
            'nom' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users',
            'mot_de_passe' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
            ],
            'role' => 'required|in:client,pharmacien',
        ],
        );

        // 2. Création de l'utilisateur
        $user = User::create([
            'nom' => $validatedData['nom'],
            'email' => $validatedData['email'],
            'mot_de_passe' => Hash::make($validatedData['mot_de_passe']),
            'role' => $validatedData['role']
        ]);

        // 3. Création du profil spécifique
        if ($validatedData['role'] === 'client') {
            Client::create([
                'nom' => $validatedData['nom'],
                'email' => $validatedData['email'],
                'id_utilisateur' => $user->id
            ]);
        } elseif ($validatedData['role'] === 'pharmacien') {
            Pharmacien::create([
                'nom' => $validatedData['nom'],
                'email' => $validatedData['email'],
                'id_utilisateur' => $user->id
            ]);
        }

        // 3. Redirection vers la page de connexion avec message de succès
        return redirect('/pharmacy/login')
            ->with('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/pharmacy/login');
    }
}
