<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Option extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_option';


    public $timestamps = false;

    protected $fillable = [
        'nom',
        'description',
        'tarif_journalier',
    ];

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'location_option', 'id_option', 'id_location');
    }
}
