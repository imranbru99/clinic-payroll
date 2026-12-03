<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0293_record', function (Blueprint $table) {
            $table->id();
            $table->string('pay_period');
            $table->string('worker_name');
            $table->decimal('hours_worked', 12, 2)->default(0);
            $table->string('priority_band');
            $table->dateTime('window_start')->nullable();
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0293_record');
    }
};
