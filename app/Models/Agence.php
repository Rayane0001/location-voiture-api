<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agence extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_agence';


    public $timestamps = false;

    protected $fillable = [
        'nom',
        'adresse',
        'ville',
        'code_postal',
    ];

    public function agent(): HasMany
    {
        return $this->hasMany(Agent::class, 'id_agence_affectation', 'id_agence');
    }

    public function voitures(): HasMany
    {
        return $this->hasMany(Voiture::class, 'id_agence', 'id_agence');
    }

    public function locationsDepart(): HasMany
    {
        return $this->hasMany(Location::class, 'id_agence_depart', 'id_agence');
    }

    public function locationsRetour(): HasMany
    {
        return $this->hasMany(Location::class, 'id_agence_retour', 'id_agence');
    }
}
