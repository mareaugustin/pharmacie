<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $role = $request->query('role');
        $users = $role ? User::where('role', $role)->get() : User::all();

        return view('users.afficher', compact('users', 'role'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.modifier', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:client,pharmacien',
        ]);

        // 2. Mise à jour ou création du profil spécifique
        if ($user->role === 'client'&& $user->clients) {
            $user->clients->updateOrCreate(
                ['id_utilisateur' => $user->id],
                [
                    'nom' => $validated['nom'],
                    'email' => $validated['email'],
                    'role' => $validated['role']
                ]
            );
        } 
        elseif ($user->role === 'pharmacien' && $user->pharmaciens) {
            $user->pharmaciens->updateOrCreate(
                ['id_utilisateur' => $user->id],
                [
                    'nom' => $validated['nom'],
                    'email' => $validated['email'],
                    'role' => $validated['role']
                ]
            );
        }

        // 1. Mise à jour de l'utilisateur principal
        $user->update($validated);

        return redirect()->route('users.afficher')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        
        // Suppression du profil spécifique en premier
        if ($user->role === 'client' && $user->clients) {
            $user->clients->delete();
        } elseif ($user->role === 'pharmacien' && $user->pharmaciens) {
            $user->pharmaciens->delete();
        }
        
        // Puis suppression de l'utilisateur
        $user->delete();

        return redirect()->route('users.afficher')->with('success', 'Utilisateur supprimé.');
    }

    public function confirmDelete(User $user)
    {
        return view('users.supprimer', compact('user'));
    }
}
