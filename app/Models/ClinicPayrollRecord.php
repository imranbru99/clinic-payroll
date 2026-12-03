<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicPayrollRecord extends Model
{
    protected $table = 'b0293_record';

    protected $fillable = ['pay_period', 'worker_name', 'hours_worked', 'priority_band', 'window_start', 'sequence_no'];

    protected $casts = ['hours_worked' => 'decimal:2', 'window_start' => 'datetime'];
}
