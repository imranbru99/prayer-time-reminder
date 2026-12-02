<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salah_days', function (Blueprint $table) {
            $table->id();
            $table->string('city_name');
            $table->date('salah_date')->nullable();
            $table->string('method_name');
            $table->string('fajr_time');
            $table->string('dhuhr_time');
            $table->string('asr_time');
            $table->string('maghrib_time');
            $table->string('isha_time');
            $table->string('in_jamaah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salah_days');
    }
};
