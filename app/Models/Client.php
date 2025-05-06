<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_client';


    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nom',
        'prenom',
        'email_contact',
        'telephone',
        'date_naissance',
        'num_permis',
        'date_delivrance_permis',
        'pays_delivrance_permis',
        'adresse_facturation',
        'code_postal_facturation',
        'ville_facturation',
        'pays_facturation',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_delivrance_permis' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'id_client', 'id_client');
    }
}
