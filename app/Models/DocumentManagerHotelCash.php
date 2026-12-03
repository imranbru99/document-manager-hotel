<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerHotelCash extends Model
{
    protected $table = 'b0566_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'reference_code', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
