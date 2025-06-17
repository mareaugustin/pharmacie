<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
	public $timestamps = true;

	protected $casts = [
		'id_utilisateur' => 'int'
	];

	protected $fillable = [
		'nom',
		'email',
		'id_utilisateur'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_utilisateur');
	}

    public function achats()
	{
		return $this->hasMany(Achat::class, 'id_client');
	}
}
