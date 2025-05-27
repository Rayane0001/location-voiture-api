<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Garantie extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_garantie';


    public $timestamps = false;

    protected $fillable = [
        'nom',
        'description',
        'tarif_journalier',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'id_garantie', 'id_garantie');
    }
}
