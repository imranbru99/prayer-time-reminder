<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalahDay extends Model
{
    protected $table = 'salah_days';

    protected $fillable = ['city_name', 'salah_date', 'method_name', 'fajr_time', 'dhuhr_time', 'asr_time', 'maghrib_time', 'isha_time', 'in_jamaah'];

    protected $casts = ['salah_date' => 'date'];
}
