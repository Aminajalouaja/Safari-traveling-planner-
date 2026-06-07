<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'type',
        'prix',
        'horaire',
        'description',
        'destination',
        'latitude',
        'longitude',
        'est_actif',
        'nom_ar',
        'description_ar',
        'destination_ar',
    ];


    // casts used for type 
    protected $casts = [
        'est_actif' => 'boolean',
        'prix'      => 'float',
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    // ---- Accessors for Translation ----
    public function getNomAttribute($value)
    {
        // if current local language is arabic nom not null 
        if (app()->getLocale() === 'ar' && $this->nom_ar) {
            return $this->nom_ar;
        }
        return $value;
    }

    public function getDescriptionAttribute($value)
    {
        if (app()->getLocale() === 'ar' && $this->description_ar) {
            return $this->description_ar;
        }
        return $value;
    }

    public function getDestinationAttribute($value)
    {
        if (app()->getLocale() === 'ar' && $this->destination_ar) {
            return $this->destination_ar;
        }
        return $value;
    }

    // ---- Scopes ----
    public function scopeActif($query)
    {
        // only return active activies 
        return $query->where('est_actif', true);
    }

    // public function scopeDestination($query, string $destination)

    // {
    //     // 
    //     return $query->where('destination', 'LIKE', '%' . $destination . '%');
    // }


    public function scopeBudget($query, float $budget)
    {
        // filter actvites by price 
        return $query->where('prix', '<=', $budget);
    }

    public function scopeType($query, string $type)
    {
        // filter by type of activies 
        return $query->where('type', $type);
    }
}