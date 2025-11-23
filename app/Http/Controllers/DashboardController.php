<?php

namespace App\Http\Controllers;

use App\Models\LateAttendance;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $today = Carbon::today('Asia/Jakarta');
            
            // Hitung statistik
            $todayLateCount = LateAttendance::whereDate('date', $today)->count();
            $totalAttendance = Attendance::whereDate('date', $today)->count();
            $totalStudents = Student::count();
            
            // Data siswa terlambat hari ini
           $recentLateStudents = LateAttendance::with(['recordedBy']) // HAPUS 'student'
    ->whereDate('date', $today)
    ->orderBy('created_at', 'desc')
    ->take(5)
    ->get();

            // Format waktu dan tanggal
            $currentTime = now('Asia/Jakarta')->format('H:i:s');
            $currentDate = $this->indonesianDate(now('Asia/Jakarta'));
            $isLateTime = now('Asia/Jakarta')->format('H:i') > '06:30';

            // Timezone info untuk Bandung
            $timezoneInfo = [
                'name' => 'Bandung',
                'timezone' => 'Asia/Jakarta',
                'offset' => 'UTC+7',
                'region' => 'WIB (Western Indonesian Time)'
            ];

            // School schedule
            $schoolSchedule = [
                'start' => '06:00',
                'late_threshold' => '06:30',
                'end' => '15:00'
            ];

            return view('dashboard', [
                'todayLateCount' => $todayLateCount,
                'totalAttendance' => $totalAttendance,
                'totalStudents' => $totalStudents,
                'recentLateStudents' => $recentLateStudents,
                'today' => $today,
                'currentTime' => $currentTime,
                'currentDate' => $currentDate,
                'isLateTime' => $isLateTime,
                'timezoneInfo' => $timezoneInfo,
                'schoolSchedule' => $schoolSchedule
            ]);

        } catch (\Exception $e) {
            // Fallback jika ada error
            return view('dashboard', [
                'todayLateCount' => 0,
                'totalAttendance' => 0,
                'totalStudents' => 0,
                'recentLateStudents' => collect(),
                'today' => Carbon::today('Asia/Jakarta'),
                'currentTime' => now('Asia/Jakarta')->format('H:i:s'),
                'currentDate' => $this->indonesianDate(now('Asia/Jakarta')),
                'isLateTime' => false,
                'timezoneInfo' => [
                    'name' => 'Bandung',
                    'timezone' => 'Asia/Jakarta',
                    'offset' => 'UTC+7',
                    'region' => 'WIB (Western Indonesian Time)'
                ],
                'schoolSchedule' => [
                    'start' => '06:00',
                    'late_threshold' => '06:30',
                    'end' => '15:00'
                ]
            ]);
        }
    }

    /**
     * Format tanggal Indonesia
     */
    private function indonesianDate($date)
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

        $date = Carbon::parse($date);
        $day = $days[$date->format('l')];
        $month = $months[$date->format('F')];

        return $day . ', ' . $date->format('d') . ' ' . $month . ' ' . $date->format('Y');
    }
}