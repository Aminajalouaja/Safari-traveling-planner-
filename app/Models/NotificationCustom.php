<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationCustom extends Model
{
    use HasFactory;

    protected $table = 'notifications_custom';

    protected $fillable = [
        'user_id',
        'message',
        'est_lue',
    ];

    protected $casts = [
        'est_lue' => 'boolean',
    ];

    // ---- Relations ----
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ---- Scopes ----
    public function scopeNonLue($query)
    {
        return $query->where('est_lue', false);
    }

    // ---- Accessors ----
    public function getTitreAttribute(): string
    {
        if (str_contains(strtolower($this->message), 'bienvenue')) {
            return '🎉 Bienvenue !';
        }
        if (str_contains(strtolower($this->message), 'programme') || str_contains(strtolower($this->message), 'prêt')) {
            return '🗺️ Programme prêt !';
        }
        return '🔔 Notification';
    }

    // ---- Helpers ----
    public static function envoyerA(int $userId, string $message): self
    {
        return self::create([
            'user_id' => $userId,
            'message' => $message,
            'est_lue' => false,
        ]);
    }
}