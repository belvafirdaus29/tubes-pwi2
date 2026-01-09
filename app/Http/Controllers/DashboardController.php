<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $employee = auth()->user(); // This is already an Employee model
        
        if ($employee->isAdmin()) {
            return $this->adminDashboard();
        }
        
        return $this->employeeDashboard($employee);
    }
    
    private function adminDashboard()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;
        
        // Total employees
        $totalEmployees = Employee::where('status', 'active')->count();
        
        // Today's attendance
        $todayPresent = Attendance::whereDate('date', $today)
            ->whereNotNull('check_in')
            ->count();
        
        // This month's attendance rate
        $monthlyAttendances = Attendance::whereMonth('date', $thisMonth)
            ->whereYear('date', $thisYear)
            ->where('status', 'present')
            ->count();
        
        $workingDays = Carbon::now()->diffInDaysFiltered(function(Carbon $date) {
            return $date->isWeekday();
        }, Carbon::now()->startOfMonth());
        
        $expectedAttendances = $totalEmployees * $workingDays;
        $attendanceRate = $expectedAttendances > 0 ? round(($monthlyAttendances / $expectedAttendances) * 100, 1) : 0;
        
        // Recent attendances
        $recentAttendances = Attendance::whereDate('date', $today)
            ->whereNotNull('check_in')
            ->with('employee')
            ->orderBy('check_in', 'desc')
            ->limit(5)
            ->get();
        
        // Pending validations list (changed from count to collection)
        $pendingValidations = Attendance::where('status', 'pending')
            ->with('employee')
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();
        
        // Weekly data for chart
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklyData[] = [
                'date' => $date->format('d M'),
                'present' => Attendance::whereDate('date', $date)->where('status', 'present')->count(),
                'leave' => Attendance::whereDate('date', $date)->whereIn('status', ['leave', 'sick'])->count(),
                'absent' => Attendance::whereDate('date', $date)->where('status', 'absent')->count(),
            ];
        }
        
        // Stats for pie chart
        $stats = [
            'total_employees' => $totalEmployees,
            'present_today' => $todayPresent,
            'leave_today' => Attendance::whereDate('date', $today)->whereIn('status', ['leave', 'sick'])->count(),
            'absent_today' => Attendance::whereDate('date', $today)->where('status', 'absent')->count(),
        ];
        
        return view('dashboard', compact(
            'stats',
            'weeklyData',
            'recentAttendances',
            'pendingValidations'
        ));
    }
    
    private function employeeDashboard($employee)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;
        
        // Today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();
        
        // This month's statistics
        $monthlyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $thisMonth)
            ->whereYear('date', $thisYear)
            ->get();
        
        $presentDays = $monthlyAttendances->where('status', 'present')->count();
        $lateDays = $monthlyAttendances->where('status', 'late')->count();
        $absentDays = $monthlyAttendances->where('status', 'absent')->count();
        
        // Recent attendances
        $recentAttendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard.employee', compact(
            'todayAttendance',
            'presentDays',
            'lateDays',
            'absentDays',
            'recentAttendances'
        ));
    }
}