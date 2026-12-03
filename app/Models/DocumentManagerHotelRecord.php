<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerHotelRecord extends Model
{
    protected $table = 'b0566_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'due_on', 'quantity_count', 'condition_note'];

    protected $casts = ['checked_in' => 'boolean', 'due_on' => 'date'];
}
