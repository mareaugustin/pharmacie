<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Produit extends Model
{
    //
    protected $table = 'produits';
    protected $fillable = [
        'nom',
        'description',
        'image',
        'prix',
        'stock',
        'categorie'
    ];
    protected $casts = [
        'prix' => 'decimal:2',
        'stock' => 'integer',
    ];
    public $timestamps = true;

    public function achats()
	{
		return $this->hasMany(Achat::class, 'id_produit');
	}

    public static function stockCritique()
	{
		return self::where('stock', '<=', 5)->pluck('nom')->map(function ($nom) {
                    return htmlspecialchars_decode($nom, ENT_QUOTES);
                })->implode(', ');
	}

    public static function produitsParCategorie()
    {
        return self::select('categorie', DB::raw('count(*) as total'))
                ->groupBy('categorie')
                ->orderBy('categorie')
                ->get()
                ->pluck('categorie');
    }

    public static function produitsCategorieData()
    {
        return self::select('categorie', DB::raw('count(*) as total'))
                ->groupBy('categorie')
                ->orderBy('categorie')
                ->get()
                ->pluck('total');
    }

    public static function produitsAchatsLabel($limit = 5)
	{
		return self::join('achats', 'produits.id', '=', 'achats.id_produit')
			->select('produits.nom', DB::raw('SUM(achats.stock) as total_achats'))
			->groupBy('produits.id', 'produits.nom')
			->orderByDesc('total_achats')
			->limit($limit)
			->pluck('nom');
	}

	public static function produitsAchatsData($limit = 5)
	{
		return self::join('achats', 'produits.id', '=', 'achats.id_produit')
			->select('produits.nom', DB::raw('SUM(achats.stock) as total_achats'))
			->groupBy('produits.id', 'produits.nom')
			->orderByDesc('total_achats')
			->limit($limit)
			->pluck('total_achats');
	}
    
}
