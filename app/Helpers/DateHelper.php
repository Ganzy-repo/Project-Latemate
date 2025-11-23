<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    /**
     * Format tanggal Indonesia
     */
    public static function indonesianDate($date)
    {
        $days = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin', 
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $months = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember'
        ];

        $date = Carbon::parse($date)->setTimezone('Asia/Jakarta');
        $day = $days[$date->format('l')];
        $month = $months[$date->format('F')];

        return $day . ', ' . $date->format('d') . ' ' . $month . ' ' . $date->format('Y');
    }

    /**
     * Format waktu dengan AM/PM atau 24 jam
     */
    public static function formatTime($time, $format = '24')
    {
        $time = Carbon::parse($time)->setTimezone('Asia/Jakarta');
        
        if ($format === '12') {
            return $time->format('h:i A'); // 02:30 PM
        }
        
        return $time->format('H:i'); // 14:30
    }

    /**
     * Format tanggal dan waktu lengkap
     */
    public static function fullDateTime($datetime, $timeFormat = '24')
    {
        $date = self::indonesianDate($datetime);
        $time = self::formatTime($datetime, $timeFormat);
        
        return $date . ' ' . $time;
    }

    /**
     * Waktu yang lalu (time ago)
     */
    public static function timeAgo($datetime)
    {
        return Carbon::parse($datetime)->setTimezone('Asia/Jakarta')->locale('id')->diffForHumans();
    }

    /**
     * Cek apakah waktu sudah lewat batas keterlambatan (STANDARD BANDUNG)
     */
    public static function isLate($time = null, $lateThreshold = '07:00')
    {
        $currentTime = $time ? Carbon::parse($time) : Carbon::now('Asia/Jakarta');
        $threshold = Carbon::createFromTimeString($lateThreshold, 'Asia/Jakarta');
        
        return $currentTime->gt($threshold);
    }

    /**
     * Jam masuk dan batas keterlambatan (STANDARD SEKOLAH BANDUNG)
     */
    public static function getSchoolSchedule()
    {
        return [
            'start' => '06:30',
            'late_threshold' => '07:00', // Batas telat jam 7 pagi
            'end' => '15:00',
            'timezone' => 'WIB (Asia/Bandung)'
        ];
    }

    /**
     * Get current time in Bandung
     */
    public static function currentBandungTime()
    {
        return Carbon::now('Asia/Jakarta');
    }

    /**
     * Cek status keterlambatan berdasarkan waktu input
     */
    public static function getLateStatus($time, $lateThreshold = '07:00')
    {
        $inputTime = Carbon::parse($time)->setTimezone('Asia/Jakarta');
        $threshold = Carbon::createFromTimeString($lateThreshold, 'Asia/Jakarta');
        
        if ($inputTime->gt($threshold)) {
            $minutesLate = $inputTime->diffInMinutes($threshold);
            return [
                'status' => 'late',
                'minutes' => $minutesLate,
                'message' => "Terlambat $minutesLate menit"
            ];
        }
        
        return [
            'status' => 'on_time',
            'minutes' => 0,
            'message' => 'Tepat waktu'
        ];
    }
}