<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Setting;
use Carbon\Carbon;

class ValidationController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee.department');

        // Filter by date (default to today if not specified)
        $date = $request->filled('date') ? $request->date : now()->format('Y-m-d');
        $query->whereDate('date', $date);

        // Filter by department
        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        // Filter by validation status
        if ($request->filled('validation_status')) {
            if ($request->validation_status === 'pending') {
                $query->where('status', 'pending');
            } elseif ($request->validation_status === 'validated') {
                $query->whereIn('status', ['present', 'late']);
            }
        } else {
            // Default: show only pending
            $query->where('status', 'pending');
        }

        $attendances = $query->orderBy('check_in', 'asc')
            ->paginate(20);

        // Add is_validated attribute for view compatibility
        foreach ($attendances as $attendance) {
            $attendance->is_validated = in_array($attendance->status, ['present', 'late']);
        }

        // Keep the old variable name for backward compatibility
        $pendingAttendances = $attendances;

        // Add statistics for the view
        $pendingCount = Attendance::where('status', 'pending')->count();
        $todayCount = Attendance::whereDate('date', Carbon::today())->count();
        
        // Get departments for filter dropdown
        $departments = Department::where('is_active', true)->get();

        return view('validasi-presensi.index', compact('attendances', 'pendingAttendances', 'pendingCount', 'todayCount', 'departments'));
    }

    public function validate(Request $request, Attendance $attendance)
    {
        // Get work start time from settings (default 08:00)
        $workStartTime = Setting::get('work_start_time', '08:00');
        
        // Parse check-in time
        $checkInTime = Carbon::parse($attendance->check_in);
        $workStart = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $workStartTime);
        
        // Determine status: 'present' if on time, 'late' if after work start time
        $status = $checkInTime->lte($workStart) ? 'present' : 'late';
        
        // Calculate late duration in minutes if late
        $lateMinutes = 0;
        if ($status === 'late') {
            $lateMinutes = $checkInTime->diffInMinutes($workStart);
        }

        $attendance->update([
            'status' => $status,
            'notes' => $status === 'late' ? "Terlambat {$lateMinutes} menit" : $request->notes,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil divalidasi',
            'status' => $status === 'present' ? 'Hadir' : 'Terlambat'
        ]);
    }

    public function reject(Request $request, Attendance $attendance)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $attendance->update([
            'status' => 'absent',
            'notes' => 'Ditolak: ' . $request->reason,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Presensi berhasil ditolak'
        ]);
    }

    public function validateBulk(Request $request)
    {
        // Get work start time from settings (default 08:00)
        $workStartTime = Setting::get('work_start_time', '08:00');
        
        // Get all pending attendances
        $pendingAttendances = Attendance::where('status', 'pending')->get();
        
        $count = 0;
        foreach ($pendingAttendances as $attendance) {
            // Parse check-in time
            $checkInTime = Carbon::parse($attendance->check_in);
            $workStart = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $workStartTime);
            
            // Determine status
            $status = $checkInTime->lte($workStart) ? 'present' : 'late';
            
            // Calculate late duration if late
            $notes = null;
            if ($status === 'late') {
                $lateMinutes = $checkInTime->diffInMinutes($workStart);
                $notes = "Terlambat {$lateMinutes} menit";
            }
            
            $attendance->update([
                'status' => $status,
                'notes' => $notes,
                'validated_by' => Auth::id(),
                'validated_at' => now(),
            ]);
            
            $count++;
        }

        return response()->json([
            'success' => true,
            'message' => "{$count} presensi berhasil divalidasi",
            'count' => $count
        ]);
    }
}