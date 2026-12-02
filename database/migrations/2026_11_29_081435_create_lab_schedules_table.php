<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('lab_name');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('activity_name');
            $table->string('pic_name');

            $table->enum('status', [
                'terjadwal',
                'berlangsung',
                'selesai',
                'dibatalkan'
            ])->default('terjadwal');

            $table->timestamps();
            $table->index(['date', 'lab_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_schedules');
    }
};