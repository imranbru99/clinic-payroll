<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicPayrollCash extends Model
{
    protected $table = 'b0293_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'late_fee', 'issued_on', 'due_on', 'tax_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
