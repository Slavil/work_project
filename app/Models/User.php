<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'external_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class)
            ->withTimestamps();
    }

    public function officeAttendances(): HasMany
    {
        return $this->hasMany(OfficeAttendance::class);
    }

    public function reviewedAttendances(): HasMany
    {
        return $this->hasMany(
            OfficeAttendance::class,
            'reviewed_by'
        );
    }

    public function extraWorkEntries(): HasMany
    {
        return $this->hasMany(ExtraWorkEntry::class);
    }
}