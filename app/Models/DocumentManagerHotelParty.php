<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerHotelParty extends Model
{
    protected $table = 'b0566_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'due_on', 'priority_band', 'channel_name'];

    protected $casts = ['due_on' => 'date'];
}
