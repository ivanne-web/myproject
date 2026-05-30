<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::where('user_id', Auth::id())
                        ->orderBy('attendance_date', 'desc')
                        ->get();
        
        return view('attendance.index', compact('attendances'));
    }

    public function create()
    {
        return view('attendance.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'attendance_date' => 'required|date',
            'status' => 'required|in:Present,Absent,Late',
            'remarks' => 'nullable|string|max:255',
        ]);

        Attendance::create([
            'user_id' => Auth::id(),
            'attendance_date' => $request->attendance_date,
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('attendance.index')
                         ->with('success', 'Nen Record saved successfully!');
    }

    public function edit(Attendance $attendance)
    {
        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }
        return view('attendance.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'attendance_date' => 'required|date',
            'status' => 'required|in:Present,Absent,Late',
            'remarks' => 'nullable|string|max:255',
        ]);

        $attendance->update([
            'attendance_date' => $request->attendance_date,
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('attendance.index')
                         ->with('success', 'Nen Record updated successfully!');
    }

    public function destroy(Attendance $attendance)
    {
        if ($attendance->user_id !== Auth::id()) {
            abort(403);
        }

        $attendance->delete();

        return redirect()->route('attendance.index')
                         ->with('success', 'Nen Record deleted successfully!');
    }
}