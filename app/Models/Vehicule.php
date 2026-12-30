<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    protected $fillable = [
    'categorie_id',
    'marque',
    'modele',
    'annee',
    'prix_jour',
    'disponible',
    'description',
];
}
