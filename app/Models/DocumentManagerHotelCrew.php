<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerHotelCrew extends Model
{
    protected $table = 'b0566_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'review_on', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
