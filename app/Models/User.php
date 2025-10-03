<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasRoles, Notifiable;

    // Champs autorisés à être remplis automatiquement
    protected $fillable = [
        'name',
        'email',
        'password',
        // ajoute ici d'autres champs si tu en as (ex: role, phone, etc.)
    ];

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function logs()
    {
        return $this->hasMany(Log::class);
    }
}
