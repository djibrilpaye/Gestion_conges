<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    // 🧩 Champs autorisés à l’écriture
    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'reason',
        'status',
    ];

    // 🔗 Relation avec l'utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // 📅 Casts automatiques pour les dates
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // 🔍 Scope pour filtrer par statut
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
