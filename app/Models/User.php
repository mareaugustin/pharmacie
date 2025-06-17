<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
	public $timestamps = true;

	protected $fillable = [
		'nom',
		'email',
		'mot_de_passe',
		'role'
	];

    protected $hidden = ['mot_de_passe'];

    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

	public function client()
	{
		return $this->hasOne(Client::class, 'id_utilisateur');
	}

	public function pharmacien()
	{
		return $this->hasOne(Pharmacien::class, 'id_utilisateur');
	}
}
