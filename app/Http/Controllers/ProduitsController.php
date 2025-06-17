<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;

class ProduitsController extends Controller
{
    /**
     * Affiche la liste des produits.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Produit::query();

        if ($search) {
            $query->where('nom', 'like', '%' . $search . '%');
        }

        $produits = $query->get();

        return view('produits.afficher', compact('produits', 'search'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['pharmacien'])) {
            return redirect()->route('login');
        }

        return view('produits.ajouter');
    }

    /**
     * Stocke un nouveau produit en base.
     */
    public function store(Request $request)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['pharmacien'])) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categorie' => 'required|string|max:255',
            'image' => 'nullable|integer|min:0'
        ]);

        Produit::create($validated);

        return redirect()->route('produits.afficher')->with('success', 'Produit ajouté avec succès.');
    }

    /**
     * Affiche un produit spécifique.
     */
    public function show(string $id)
    {
        $produit = Produit::findOrFail($id);
        return view('produits.show', compact('produit'));
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit($id)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['pharmacien'])) {
            return redirect()->route('login');
        }

        $produit = Produit::findOrFail($id);

        return view('produits.modifier', compact('produit'));
    }

    /**
     * Met à jour un produit existant.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['pharmacien'])) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|integer|min:0',
            'categorie' => 'required|string|max:255',
        ]);

        $produit = Produit::findOrFail($id);
        $produit->update($validated);

        return redirect()->route('produits.afficher')->with('success', 'Produit modifié avec succès.');
    }

    /**
     * Supprime un produit.
     */
    public function destroy($id)
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['pharmacien'])) {
            return redirect()->route('login');
        }

        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect()->route('produits.afficher')->with('success', 'Produit supprimé.');
    }

    /**
     * Affiche une confirmation de suppression.
     */
    public function confirmDelete(Produit $produit)
    {
        return view('produits.supprimer', compact('produit'));
    }
}