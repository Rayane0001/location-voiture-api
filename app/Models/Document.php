<?php

namespace App\Models;

use App\Enums\TypeDocument;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'id_location',
        'type_document',
        'chemin_fichier',
        'date_generation',
    ];

    protected $casts = [
        'date_generation' => 'datetime',
        'type_document' => TypeDocument::class,
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location', 'id_location');
    }
}
