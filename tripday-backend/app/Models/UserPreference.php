<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $table = 'UserPreferences';
    protected $primaryKey = 'Id';
    public $timestamps = false; 

    protected $fillable = [
        'UserId', 
        'PreferredCategoryId', 
        'PreferredLocationId', 
        'Weight'
    ];
}