<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achat;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;

class AchatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'client') {
            $produits = Produit::where('stock', '>', 0)
                      ->orderBy('nom')
                      ->get();
        
            $achats = Achat::where('id_client', $user->id)
                        ->get();
        
            return view('achats.afficher', compact('produits', 'achats'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id_produit = null)
    {
        $user = Auth::user();

        if ($user->role !== 'client') {
            return redirect()->route('login');
        }

        $produits = Produit::all();
        // Si un produit_id est fourni, on récupère le produit correspondant
        $produitSelectionne = null;
        if ($id_produit) {
            $produitSelectionne = Produit::find($id_produit);
            
            // Vérification que le produit existe
            if (!$produitSelectionne) {
                return redirect()->route('achats.ajouter')
                    ->with('error', 'Le produit sélectionné n\'existe pas.');
            }
        }

        return view('achats.ajouter', [
            'produits' => $produits,
            'produitSelectionne' => $produitSelectionne
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'client') {
            return redirect()->route('login');
        }

        $request->validate([
            'id_produit' => 'required|exists:produits,id',
            'stock' => 'required|integer|min:1',
        ]);

        $produit = Produit::find($request->id_produit);
    
        // Vérification du stock
        if ($produit->stock < $request->stock) {
            return back()->withInput()
                ->with('error', 'La quantité demandée n\'est pas disponible en stock.');
        }

        Achat::create([
            'id_client' => $user->id,
            'id_produit' => $request->id_produit,
            'stock' => $request->stock,
        ]);

         // Diminuer le stock du produit
        $produit->stock -= $request->stock;
        $produit->save();

        return redirect()->route('achats.afficher');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
