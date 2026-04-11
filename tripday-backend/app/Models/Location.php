<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $table = 'Locations';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Country',
        'Latitude',
        'Longitude',
    ];

    protected function casts(): array
    {
        return [
            'Latitude' => 'float',
            'Longitude' => 'float',
        ];
    }
}