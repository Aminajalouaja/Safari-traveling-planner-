<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgrammeVisite extends Model
{
    use HasFactory;

    protected $fillable = [
        'voyage_id',
        'est_modifie',
    ];

    protected $casts = [
        'est_modifie' => 'boolean',
    ];

    // ---- Relations ----
    public function voyage()
    {
        return $this->belongsTo(Voyage::class);
    }

    public function jours()
    {
        return $this->hasMany(Jour::class)->orderBy('numero_jour');
    }

    // ---- Helpers ----
    public function getTousLesLieux()
    {
        return $this->jours->flatMap(function ($jour) {
            return $jour->lieux;
        });
    }
}