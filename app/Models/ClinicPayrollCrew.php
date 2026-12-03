<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicPayrollCrew extends Model
{
    protected $table = 'b0293_crew';

    protected $fillable = ['language_name', 'shift_name', 'hourly_rate', 'hours_week', 'review_on', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
