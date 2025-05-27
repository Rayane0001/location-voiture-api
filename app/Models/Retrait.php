<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Retrait extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_retrait';
    public $timestamps = false;

    protected $fillable = [
        'date_heure_retrait',
        'kilometrage_depart',
        'niveau_carburant_depart',
        'etat_general_depart',
        'observations_depart',
        'id_user',
    ];

    protected $casts = [
        'date_heure_retrait' => 'datetime',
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
