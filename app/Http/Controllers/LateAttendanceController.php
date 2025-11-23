<?php

namespace App\Http\Controllers;

use App\Models\LateAttendance;
use Illuminate\Http\Request;

class LateAttendanceController extends Controller
{
    public function index()
    {
        $lateAttendances = LateAttendance::with(['recordedBy']) // HAPUS 'student' DARI WITH
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('late-attendances.index', compact('lateAttendances'));
    }

    public function create()
    {
        // HAPUS LINE INI: $students = Student::all();
        return view('late-attendances.create'); // HAPUS compact('students')
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'major' => 'required|string|max:50',
            'homeroom_teacher' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'reason' => 'required|string|max:500',
        ]);

        // SIMPAN LANGSUNG TANPA CEK STUDENT
        LateAttendance::create([
            'student_name' => $request->student_name,
            'class' => $request->class,
            'major' => $request->major,
            'homeroom_teacher' => $request->homeroom_teacher,
            'date' => $request->date,
            'time' => $request->time,
            'reason' => $request->reason,
            'recorded_by' => auth()->id(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Data siswa terlambat berhasil disimpan.');
    }

    public function show(LateAttendance $lateAttendance)
    {
        return view('late-attendances.show', compact('lateAttendance'));
    }

    public function edit(LateAttendance $lateAttendance)
    {
        // HAPUS LINE INI: $students = Student::all();
        return view('late-attendances.edit', compact('lateAttendance')); // HAPUS compact('students')
    }

    public function update(Request $request, LateAttendance $lateAttendance)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'major' => 'required|string|max:50',
            'homeroom_teacher' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'reason' => 'required|string|max:500',
        ]);

        $lateAttendance->update([
            'student_name' => $request->student_name,
            'class' => $request->class,
            'major' => $request->major,
            'homeroom_teacher' => $request->homeroom_teacher,
            'date' => $request->date,
            'time' => $request->time,
            'reason' => $request->reason,
        ]);

        return redirect()->route('late-attendances.index')
            ->with('success', 'Data siswa terlambat berhasil diperbarui.');
    }

    public function destroy(LateAttendance $lateAttendance)
    {
        $lateAttendance->delete();

        return redirect()->route('late-attendances.index')
            ->with('success', 'Data siswa terlambat berhasil dihapus.');
    }
}