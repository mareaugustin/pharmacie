<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Produit;
use App\Models\Achat;

class DashController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $stats = [];

        if ($user->role === 'pharmacien') {
            $stats['total_users'] = User::count();
            $stats['total_produits'] = Produit::sum('stock');
            $produitsCritiques = Produit::stockCritique();
            $stats['produits_faible_stock'] = $produitsCritiques;
            $stats['labels_produits'] = Produit::produitsParCategorie();
            $stats['data_produits'] = Produit::produitsCategorieData();
            $stats['labels_achats'] = Produit::produitsAchatsLabel();
            $stats['data_achats'] = Produit::produitsAchatsData();
            return view('dashboard.afficher', compact('stats'));
        } else{
            $stats['total_achats'] = Achat::where('id_client', $user->id)->count();
            $stats['total_depense'] = Achat::where('id_client', $user->id)
                ->get()
                ->sum(function($achat) {
                    return $achat->stock * $achat->produit->prix;
                });
            $stats['labels_achats2'] = Produit::produitsAchatsLabel();
            $stats['data_achats2'] = Produit::produitsAchatsData();
            $achats = Achat::with('produit')->latest()->take(5)->get();
            return view('dashboard.afficher', compact('stats', 'achats'));
        }
    }
}
