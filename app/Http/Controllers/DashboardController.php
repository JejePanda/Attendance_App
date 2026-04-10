<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        // Total user
        $totalUser = User::count();

        // Total absensi hari ini
        $todayAttendance = Attendance::whereDate('check_in', today())->count();

        // Data untuk grafik (optional)
        $attendanceData = Attendance::selectRaw('DATE(check_in) as date, count(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        return view('dashboard', compact(
            'totalUser',
            'todayAttendance',
            'attendanceData'
        ));
    }
}