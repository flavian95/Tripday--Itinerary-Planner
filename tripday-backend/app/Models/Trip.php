<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $table = 'Trips';

    protected $primaryKey = 'Id';

    public $timestamps = false; 

    protected $fillable = [
        'UserId',
        'Title',
        'CreatedAt',
        'StartLocationId',
        'StartLatitude',
        'StartLongitude',
        'TotalEstimatedMinutes',
        'TotalTravelTime'
    ];

    protected function casts(): array
    {
        return [
            'CreatedAt' => 'datetime',
            'StartLatitude' => 'float',
            'StartLongitude' => 'float',
            'TravelRadiusKm' => 'float',
            'TotalEstimatedMinutes' => 'integer',
            'TotalTravelTime' => 'integer'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'UserId', 'Id');
    }

    public function startLocation()
    {
        return $this->belongsTo(Location::class, 'StartLocationId', 'Id');
    }

    public function tripDestinations()
    {
        return $this->hasMany(TripDestination::class, 'TripId', 'Id');
    }
}