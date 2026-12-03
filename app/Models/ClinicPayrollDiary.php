<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicPayrollDiary extends Model
{
    protected $table = 'b0293_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'public_flag', 'next_step', 'diary_note', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
