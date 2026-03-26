<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'FirstName',
        'LastName',
        'Email',
        'Password',
        'Phone',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'Password' => 'hashed',
            'CreatedAt' => 'datetime',
        ];
    }

    // public function trips(): HasMany
    // {
    //     return $this->hasMany(Trip::class, 'UserId');
    // }

    // public function preferences(): HasMany
    // {
    //     return $this->hasMany(UserPreference::class, 'UserId');
    // }
}