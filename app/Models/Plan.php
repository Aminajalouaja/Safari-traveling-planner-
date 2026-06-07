<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory;

    protected $table = 'plans';

    protected $fillable = [
        'user_id',
        'destination',
        'type_voyage',
        'nombre_jours',
        'budget',
        'share_note',
        'shared_at',
    ];

    protected $casts = [
        'shared_at' => 'datetime',
        'budget' => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}