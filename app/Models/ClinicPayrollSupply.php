<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicPayrollSupply extends Model
{
    protected $table = 'b0293_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'contract_until', 'quality_ok', 'supply_note', 'tax_number'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
