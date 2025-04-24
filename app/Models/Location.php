<?php

namespace App\Models;

use App\Enums\StatutLocation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Location extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_location';


    public $timestamps = false;

    protected $fillable = [
        'date_debut',
        'date_fin',
        'date_reservation',
        'montant_total_estime',
        'statut',
        'id_client',
        'id_voiture_reservee',
        'id_agence_depart',
        'id_agence_retour',
        'id_garantie',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'date_reservation' => 'datetime',
        'statut' => StatutLocation::class,
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function voiture(): BelongsTo
    {
        return $this->belongsTo(Voiture::class, 'id_voiture_reservee', 'id_voiture');
    }

    public function agenceDepart(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'id_agence_depart', 'id_agence');
    }

    public function agenceRetour(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'id_agence_retour', 'id_agence');
    }

    public function garantie(): BelongsTo
    {
        return $this->belongsTo(Garantie::class, 'id_garantie', 'id_garantie');
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'location_option', 'id_location', 'id_option');
    }

    public function retrait(): HasOne
    {
        return $this->hasOne(Retrait::class, 'id_location', 'id_location');
    }

    public function retour(): HasOne
    {
        return $this->hasOne(Retour::class, 'id_location', 'id_location');
    }

    public function avenants(): HasMany
    {
        return $this->hasMany(Avenant::class, 'id_location', 'id_location');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'id_location', 'id_location');
    }
}
