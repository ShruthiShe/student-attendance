<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Student $student)
    {
        $attendances = $student->attendances()->orderBy('date', 'desc');

        // Filter by date if provided
        if ($request->has('from_date') && $request->from_date) {
            $attendances->whereDate('date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $attendances->whereDate('date', '<=', $request->to_date);
        }

        $attendances = $attendances->get();

        return view('attendance.show', compact('student', 'attendances'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        //
    }

    public function today()
    {
        $today = Carbon::today()->toDateString();
        $students = Student::all();
        $attendance = Attendance::whereDate('date', $today)->get()->keyBy('student_id');

        return view('attendance.today', compact('students', 'attendance', 'today'));
    }

    public function storeToday(Request $request)
    {
        $today = Carbon::today()->toDateString();

        $request->validate([
            'attendance' => 'required|array',
            'attendance.*' => Rule::in(['present', 'absent']),
        ]);

        foreach ($request->attendance as $studentId => $status) {

            $existingAttendance = Attendance::where('student_id', $studentId)
                ->whereDate('date', $today)
                ->first();

            if ($existingAttendance) {
                $existingAttendance->update(['status' => $status]);
            } else {
                Attendance::create([
                    'student_id' => $studentId,
                    'date' => $today,
                    'status' => $status,
                ]);
            }
        }

        return redirect()->route('attendance.today')
            ->with('success', 'Attendance marked successfully.');
    }


}
