<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agent extends Model
{
    use HasFactory;


    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'id_agence_affectation',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function agence(): BelongsTo
    {
        return $this->belongsTo(Agence::class, 'id_agence_affectation', 'id_agence');
    }
}
