<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerHotelSupply extends Model
{
    protected $table = 'b0566_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'preferred', 'contract_until', 'quality_ok', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
