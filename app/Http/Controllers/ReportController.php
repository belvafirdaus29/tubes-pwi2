<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $departments = Department::where('is_active', true)->get();
        
        // Calculate statistics for current month
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        
        // Get attendance data for current month
        $attendances = Attendance::whereBetween('date', [$startDate, $endDate])->get();
        
        $totalPresent = $attendances->where('status', 'present')->count();
        $totalLeave = $attendances->where('status', 'leave')->count();
        $totalSick = $attendances->where('status', 'sick')->count();
        // Count all statuses except 'present', 'leave', 'sick' as absent (including 'late', 'pending', 'absent')
        $totalAbsent = $attendances->whereNotIn('status', ['present', 'leave', 'sick'])->count();
        
        // NEW: Persentase kehadiran = Total Hadir / Total Semua Record Presensi
        $totalAllAttendances = $totalPresent + $totalLeave + $totalSick + $totalAbsent;
        
        $stats = [
            'total_present' => $totalPresent,
            'total_leave' => $totalLeave,
            'total_sick' => $totalSick,
            'total_absent' => $totalAbsent,
            'attendance_rate' => $totalAllAttendances > 0 
                ? round(($totalPresent / $totalAllAttendances) * 100, 1) 
                : 0,
        ];
        
        // Get monthly trend data for the last 12 months
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
            
            $monthAttendances = Attendance::whereBetween('date', [$monthStart, $monthEnd])->get();
            
            $monthlyData[] = [
                'month' => $monthStart->format('M Y'),
                'present' => $monthAttendances->where('status', 'present')->count(),
                'leave' => $monthAttendances->where('status', 'leave')->count(),
                'sick' => $monthAttendances->where('status', 'sick')->count(),
                'absent' => $monthAttendances->whereNotIn('status', ['present', 'leave', 'sick'])->count(),
            ];
        }
        
        // Department statistics
        $departmentStats = Department::where('is_active', true)
            ->withCount(['employees' => function($query) {
                $query->where('status', 'active');
            }])
            ->get()
            ->map(function($dept) use ($startDate, $endDate) {
                $employeeIds = $dept->employees()->where('status', 'active')->pluck('id');
                
                if ($employeeIds->isEmpty()) {
                    return [
                        'name' => $dept->name,
                        'attendance_rate' => 0,
                        'total_employees' => 0,
                    ];
                }
                
                $deptAttendances = Attendance::whereIn('employee_id', $employeeIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get();
                
                $presentCount = $deptAttendances->where('status', 'present')->count();
                $totalDeptAttendances = $deptAttendances->count();
                
                $attendanceRate = $totalDeptAttendances > 0 
                    ? round(($presentCount / $totalDeptAttendances) * 100, 1) 
                    : 0;
                
                return [
                    'name' => $dept->name,
                    'attendance_rate' => $attendanceRate,
                    'total_employees' => $employeeIds->count(),
                ];
            });
        
        return view('laporan.index', compact('departments', 'stats', 'monthlyData', 'departmentStats'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:daily,monthly,custom',
            'start_date' => 'required_if:report_type,custom|date',
            'end_date' => 'required_if:report_type,custom|date|after_or_equal:start_date',
            'department_id' => 'nullable|exists:departments,id',
            'format' => 'required|in:pdf,excel',
        ]);

        // Determine date range
        switch ($request->report_type) {
            case 'daily':
                $startDate = Carbon::today();
                $endDate = Carbon::today();
                break;
            case 'monthly':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'custom':
                $startDate = Carbon::parse($request->start_date);
                $endDate = Carbon::parse($request->end_date);
                break;
        }

        // Get attendance data
        $query = Attendance::with(['employee.department'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $attendances = $query->orderBy('date')->orderBy('check_in')->get();

        // Generate statistics
        $totalEmployees = Employee::where('status', 'active')->count();
        $totalPresent = $attendances->where('status', 'present')->count();
        $totalLeave = $attendances->where('status', 'leave')->count();
        $totalSick = $attendances->where('status', 'sick')->count();
        // Count all statuses except 'present', 'leave', 'sick' as absent (including 'late', 'pending', 'absent')
        $totalAbsent = $attendances->whereNotIn('status', ['present', 'leave', 'sick'])->count();
        
        $workingDays = $startDate->diffInDaysFiltered(function (Carbon $date) {
            return !$date->isWeekend();
        }, $endDate) + 1;
        
        // NEW: Persentase kehadiran = Total Hadir / Total Semua Record Presensi
        $totalAllAttendances = $totalPresent + $totalLeave + $totalSick + $totalAbsent;
        
        $stats = [
            'total_days' => $startDate->diffInDays($endDate) + 1,
            'working_days' => $workingDays,
            'total_employees' => $totalEmployees,
            'total_present' => $totalPresent,
            'total_leave' => $totalLeave,
            'total_sick' => $totalSick,
            'total_absent' => $totalAbsent,
            'attendance_rate' => $totalAllAttendances > 0 
                ? round(($totalPresent / $totalAllAttendances) * 100, 1) 
                : 0,
        ];

        if ($request->format === 'pdf') {
            return $this->generatePDFView($attendances, $stats, $startDate, $endDate);
        } else {
            return $this->generateExcel($attendances, $stats, $startDate, $endDate);
        }
    }

    private function generatePDFView($attendances, $stats, $startDate, $endDate)
    {
        // Return HTML view that can be printed as PDF
        return view('reports.print', [
            'attendances' => $attendances,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    private function generateExcel($attendances, $stats, $startDate, $endDate)
    {
        // Return CSV format
        $filename = 'laporan-presensi-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attendances, $stats) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['Laporan Presensi Karyawan']);
            fputcsv($file, ['Tanggal Generate', now()->format('d/m/Y H:i:s')]);
            fputcsv($file, []);
            
            // Statistics
            fputcsv($file, ['RINGKASAN']);
            fputcsv($file, ['Total Karyawan', $stats['total_employees']]);
            fputcsv($file, ['Total Hadir', $stats['total_present']]);
            fputcsv($file, ['Total Izin', $stats['total_leave']]);
            fputcsv($file, ['Total Sakit', $stats['total_sick']]);
            fputcsv($file, ['Total Alpha', $stats['total_absent']]);
            fputcsv($file, ['Persentase Kehadiran', $stats['attendance_rate'] . '%']);
            fputcsv($file, []);
            
            // Data header
            fputcsv($file, ['Tanggal', 'Nama Karyawan', 'Departemen', 'Check In', 'Check Out', 'Status', 'Catatan']);
            
            // Data rows
            foreach ($attendances as $attendance) {
                // Map status to Indonesian, treating anything other than present/leave/sick as Alpha
                $statusText = 'Alpha';
                if ($attendance->status === 'present') {
                    $statusText = 'Hadir';
                } elseif ($attendance->status === 'leave') {
                    $statusText = 'Izin';
                } elseif ($attendance->status === 'sick') {
                    $statusText = 'Sakit';
                }
                
                fputcsv($file, [
                    $attendance->date->format('d/m/Y'),
                    $attendance->employee->name ?? '-',
                    $attendance->employee->department->name ?? '-',
                    $attendance->check_in ? $attendance->check_in->format('H:i:s') : '-',
                    $attendance->check_out ? $attendance->check_out->format('H:i:s') : '-',
                    $statusText,
                    $attendance->notes ?? '-',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}