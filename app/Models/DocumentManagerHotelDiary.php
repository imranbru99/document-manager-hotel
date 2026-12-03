<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerHotelDiary extends Model
{
    protected $table = 'b0566_diary';

    protected $fillable = ['entry_title', 'location_name', 'follow_up_on', 'entry_body', 'severity', 'next_step'];

    protected $casts = ['follow_up_on' => 'date'];
}
