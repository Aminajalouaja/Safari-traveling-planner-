<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lieu extends Model
{
    use HasFactory;
    protected $table = 'lieux';

    protected $fillable = [
        'nom',
        'categorie',
        'description',
        'prix',
        'latitude',
        'longitude',
        'horaire_ouverture',
        'horaire_fermeture',
        'destination',
        'est_actif',
        'image_url',
        'site_web',
        'phone',
        'adresse',
        'nom_ar',
        'description_ar',
        'destination_ar',
    ];

    protected $casts = [
        'est_actif' => 'boolean',
        'prix'      => 'float',
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    // ---- Accessors for Translation ----
    public function getNomAttribute($value)
    {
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

    // ---- Relations ----
    public function jours()
    {
        return $this->belongsToMany(Jour::class, 'jour_lieu')
                    ->withPivot('ordre')
                    ->withTimestamps();
    }

    // ---- Scopes ----
    public function scopeActif($query)
    {
        return $query->where('est_actif', true);
    }

    public function scopeDestination($query, string $destination)
    {
        return $query->where('destination', 'LIKE', '%' . $destination . '%');
    }

    public function scopeBudget($query, float $budget)
    {
        return $query->where('prix', '<=', $budget);
    }

    public function scopeCategorie($query, string $categorie)
    {
        return $query->where('categorie', $categorie);
    }

    public function voyage()
{
    return $this->belongsTo(Voyage::class);
}
}