<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Categorie extends Model
{
    use HasFactory;

    public $timestamps= false;

    protected $fillable = [
        'nom',
        'description',
        'tarif_journalier_base',
    ];


    public function voitures(): HasMany
    {
        return $this->hasMany(Voiture::class, 'id_categorie', 'id_categorie');
    }
}


