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
        'CreatedAt',
        'StartLocationId',
        'TotalEstimatedMinutes',
        'TotalTravelTime',
        'DestinationId'
    ];

    protected function casts(): array
    {
        return [
            'CreatedAt' => 'datetime',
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

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'DestinationId', 'Id');
    }
}