<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripDestination extends Model
{
    use HasFactory;

    protected $table = 'TripDestinations';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'TripId',
        'DestinationId',
        'OrderIndex',
        'PlannedArrivalTime',
        'PlannedDepartureTime',
    ];

    protected function casts(): array
    {
        return [
            'OrderIndex' => 'integer',
            'PlannedArrivalTime' => 'datetime',
            'PlannedDepartureTime' => 'datetime',
        ];
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class, 'TripId', 'Id');
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'DestinationId', 'Id');
    }
}