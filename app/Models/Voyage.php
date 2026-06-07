<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voyage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'destination', 'budget',
        'nombre_jours', 'type_voyage',
        'date_debut', 'date_fin',
        'is_shared', 'share_note',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'is_shared'  => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function programmeVisite()
    {
        return $this->hasOne(ProgrammeVisite::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    
    public function lieux()
{
    return $this->hasMany(Lieu::class);
}

    public function getDateJour(int $numeroJour): Carbon
    {
        return $this->date_debut
            ? $this->date_debut->copy()->addDays($numeroJour - 1)
            : now()->addDays($numeroJour - 1);
    }

    public function scopePartage($query)
    {
        return $query->where('is_shared', true);
    }
}