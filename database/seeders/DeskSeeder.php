<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SalahDay::query()->updateOrCreate(
            ['city_name' => 'City 1'],
            [
                'city_name' => 'City 1',
                'salah_date' => '2026-12-02',
                'method_name' => 'umm al qura',
                'fajr_time' => 'Fajr 1',
                'dhuhr_time' => 'Dhuhr 1',
                'asr_time' => 'Asr 1',
                'maghrib_time' => 'Maghrib 1',
                'isha_time' => 'Isha 1',
                'in_jamaah' => 'fajr'
            ]
        );
        \App\Models\SalahDay::query()->updateOrCreate(
            ['city_name' => 'City 2'],
            [
                'city_name' => 'City 2',
                'salah_date' => '2026-12-03',
                'method_name' => 'mwl',
                'fajr_time' => 'Fajr 2',
                'dhuhr_time' => 'Dhuhr 2',
                'asr_time' => 'Asr 2',
                'maghrib_time' => 'Maghrib 2',
                'isha_time' => 'Isha 2',
                'in_jamaah' => 'dhuhr'
            ]
        );
        \App\Models\SalahDay::query()->updateOrCreate(
            ['city_name' => 'City 3'],
            [
                'city_name' => 'City 3',
                'salah_date' => '2026-12-04',
                'method_name' => 'isna',
                'fajr_time' => 'Fajr 3',
                'dhuhr_time' => 'Dhuhr 3',
                'asr_time' => 'Asr 3',
                'maghrib_time' => 'Maghrib 3',
                'isha_time' => 'Isha 3',
                'in_jamaah' => 'asr'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Salahbell Masjid',
                'reach' => 'desk1@prayer-time-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Salahbell Masjid',
                'reach' => 'desk2@prayer-time-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Salahbell Masjid',
                'reach' => 'desk3@prayer-time-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
