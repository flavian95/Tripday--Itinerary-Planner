<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    use HasFactory;

    protected $table = 'OpeningHours';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'DestinationId',
        'DayOfWeek',
        'OpenTime',
        'CloseTime',
    ];

    protected function casts(): array
    {
        return [
            'DayOfWeek' => 'integer',
        ];
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'DestinationId', 'Id');
    }
}