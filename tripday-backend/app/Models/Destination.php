<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Destination extends Model
{
    use HasFactory;

    protected $table = 'Destinations';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'Name_En',
        'Name_Ro',
        'DestinationType',
        'Description_En',
        'Description_Ro',
        'Latitude',
        'Longitude',
        'CategoryId',
        'Image',
        'MinVisitMinutes',
        'MaxVisitMinutes',
        'AverageCostLevel',
        'Indoor',
        'Outdoor',
        'PopularityScore',
    ];

    protected function casts(): array
    {
        return [
            'Latitude' => 'float',
            'Longitude' => 'float',
            'MinVisitMinutes' => 'integer',
            'MaxVisitMinutes' => 'integer',
            'AverageCostLevel' => 'integer',
            'Indoor' => 'boolean',
            'Outdoor' => 'boolean',
            'PopularityScore' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'CategoryId', 'Id');
    }

    public function openingHours()
    {
        return $this->hasMany(OpeningHour::class, 'DestinationId', 'Id');
    }
}