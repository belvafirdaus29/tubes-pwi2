<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Department;
use Carbon\Carbon;

class AttendanceRecapController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['employee.department']);

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department);
            });
        }

        // Filter by employee
        if ($request->filled('employee')) {
            $query->where('employee_id', $request->employee);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc')
            ->paginate(20);

        $departments = Department::where('is_active', true)->get();
        $employees = Employee::where('status', 'active')->get();

        // Statistics - Create a fresh query for each stat to avoid conflicts
        $baseQuery = Attendance::with(['employee.department']);
        
        // Apply same filters to base query
        if ($request->filled('start_date')) {
            $baseQuery->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $baseQuery->whereDate('date', '<=', $request->end_date);
        }
        if ($request->filled('department')) {
            $baseQuery->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department);
            });
        }
        if ($request->filled('employee')) {
            $baseQuery->where('employee_id', $request->employee);
        }
        if ($request->filled('status')) {
            $baseQuery->where('status', $request->status);
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'total_present' => (clone $baseQuery)->where('status', 'present')->count(),
            'total_leave' => (clone $baseQuery)->whereIn('status', ['leave', 'sick'])->count(),
            'total_absent' => (clone $baseQuery)->where('status', 'absent')->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
        ];

        return view('rekap-presensi.index', compact('attendances', 'departments', 'employees', 'stats'));
    }

    public function updateStatus(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status' => 'required|in:present,absent,leave,sick',
            'notes' => 'nullable|string|max:500'
        ]);

        $attendance->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'validated_by' => auth()->user()->employee_id,
            'validated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status presensi berhasil diubah'
        ]);
    }
}