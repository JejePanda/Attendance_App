<?php

namespace App\Http\Controllers;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceController extends Controller
{
    public function index()
    {
        $data = Attendance::with('user')->latest()->get();
        return view('attendance.index', compact('data'));
    }

    public function checkin()
    {
        Attendance::create([
            'user_id' => auth()->id(),
            'check_in' => now(),
            'status' => 'hadir'
        ]);

        return back()->with('success', 'Berhasil absen');
    }

    public function export()
    {
        $data = Attendance::all();

        $pdf = Pdf::loadView('pdf.attendance', compact('data'));
        return $pdf->download('attendance.pdf');
        }
    }
