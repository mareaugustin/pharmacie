<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achat extends Model
{
    protected $table = 'achats';
	public $timestamps = false;

	protected $casts = [
		'id_client' => 'int',
		'id_produit' => 'int',
		'stock' => 'int',
    ];
    protected $fillable = [
        'id_client',
        'id_produit',
        'stock',
    ];

    public function client()
	{
		return $this->belongsTo(Client::class, 'id_client');
	}

	public function produit()
	{
		return $this->belongsTo(Produit::class, 'id_produit');
	}
}
