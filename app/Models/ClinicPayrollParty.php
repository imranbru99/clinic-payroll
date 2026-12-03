<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicPayrollParty extends Model
{
    protected $table = 'b0293_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'phone_no', 'city_name'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
