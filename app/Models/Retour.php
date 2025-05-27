<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Retour extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_retour';

    public $timestamps = false;

    protected $fillable = [
        'id_location',
        'date_heure_retour',
        'kilometrage_retour',
        'niveau_carburant_retour',
        'etat_general_retour',
        'observations_retour',
        'id_user',
    ];

    protected $casts = [
        'date_heure_retour' => 'datetime',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location', 'id_location');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
