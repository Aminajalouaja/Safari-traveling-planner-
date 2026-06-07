<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jour extends Model
{
    use HasFactory;

    protected $fillable = [
        'programme_visite_id',
        'numero_jour',
    ];

    // ---- Relations ----
    public function programmeVisite()
    {
        return $this->belongsTo(ProgrammeVisite::class);
    }

    public function lieux()
    {
        return $this->belongsToMany(Lieu::class, 'jour_lieu')
                    ->withPivot('ordre')
                    ->orderBy('jour_lieu.ordre')
                    ->withTimestamps();
    }

    // ---- Helpers ----
    public function addLieu(Lieu $lieu): void
    {
        $ordre = $this->lieux()->count() + 1;
        $this->lieux()->attach($lieu->id, ['ordre' => $ordre]);
    }

    public function removeLieu(Lieu $lieu): void
    {
        $this->lieux()->detach($lieu->id);
    }

    public function getPrixTotal(): float
    {
        return $this->lieux->sum('prix');
    }
}