<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avenant extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'id_location',
        'description',
        'montant',
        'date_ajout',
    ];

    protected $casts = [
        'date_ajout' => 'datetime',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location', 'id_location');
    }
}
