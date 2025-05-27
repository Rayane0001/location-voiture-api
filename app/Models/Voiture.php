<?php

namespace App\Models;

use App\Enums\EtatVoiture;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voiture extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_voiture';

    public $timestamps = false;

    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'annee',
        'kilometrage',
        'etat',
        'id_agence',
        'id_categorie',
    ];

    protected $casts = [
        'etat' => EtatVoiture::class,
    ];

    public function agence(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'id_agence', 'id_agence');
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'id_categorie', 'id_categorie');
    }

    public function locationsReservees(): HasMany
    {
        return $this->hasMany(Location::class, 'id_voiture_reservee', 'id_voiture');
    }
}
