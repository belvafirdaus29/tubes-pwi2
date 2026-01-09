<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    public function index()
    {
        $employee = auth()->user(); // This is already an Employee model
        $today = Carbon::today();
        
        // Check if employee is active
        if (!$employee->isActive()) {
            return redirect()->route('dashboard')->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
        }
        
        // Get today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();
        
        // Get recent attendances (last 5 days)
        $recentAttendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();
        
        return view('presensi.index', compact('todayAttendance', 'recentAttendances'));
    }

    public function checkIn(Request $request)
    {
        try {
            $employee = auth()->user(); // This is already an Employee model
            $today = Carbon::today();
            
            // Check if employee is active
            if (!$employee->isActive()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda tidak aktif'
                ], 400);
            }
            
            // Check if already checked in today
            $existing = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $today)
                ->first();
            
            if ($existing && $existing->check_in) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan check-in hari ini'
                ], 400);
            }
            
            // Save photo
            $photoPath = null;
            if ($request->has('photo')) {
                try {
                    $photoData = $request->input('photo');
                    $photoData = str_replace('data:image/jpeg;base64,', '', $photoData);
                    $photoData = str_replace(' ', '+', $photoData);
                    $photo = base64_decode($photoData);
                    
                    $filename = 'attendance_' . $employee->id . '_' . time() . '.jpg';
                    $photoPath = 'attendance/' . $filename;
                    Storage::disk('public')->put($photoPath, $photo);
                } catch (\Exception $e) {
                    Log::error('Error saving photo: ' . $e->getMessage());
                    // Continue without photo if saving fails
                }
            }
            
            // Create or update attendance with PENDING status
            $attendance = Attendance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'date' => $today
                ],
                [
                    'check_in' => Carbon::now(),
                    'check_in_photo' => $photoPath,
                    'status' => 'pending' // Changed from 'present' to 'pending'
                ]
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil. Menunggu validasi admin.',
                'time' => $attendance->check_in->format('H:i')
            ]);
        } catch (\Exception $e) {
            Log::error('Check-in error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkOut(Request $request)
    {
        try {
            $employee = auth()->user(); // This is already an Employee model
            $today = Carbon::today();
            
            // Check if employee is active
            if (!$employee->isActive()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda tidak aktif'
                ], 400);
            }
            
            // Get today's attendance
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $today)
                ->first();
            
            if (!$attendance || !$attendance->check_in) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum melakukan check-in hari ini'
                ], 400);
            }
            
            if ($attendance->check_out) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan check-out hari ini'
                ], 400);
            }
            
            // Save photo
            $photoPath = null;
            if ($request->has('photo')) {
                try {
                    $photoData = $request->input('photo');
                    $photoData = str_replace('data:image/jpeg;base64,', '', $photoData);
                    $photoData = str_replace(' ', '+', $photoData);
                    $photo = base64_decode($photoData);
                    
                    $filename = 'attendance_out_' . $employee->id . '_' . time() . '.jpg';
                    $photoPath = 'attendance/' . $filename;
                    Storage::disk('public')->put($photoPath, $photo);
                } catch (\Exception $e) {
                    Log::error('Error saving photo: ' . $e->getMessage());
                    // Continue without photo if saving fails
                }
            }
            
            // Update attendance
            $attendance->update([
                'check_out' => Carbon::now(),
                'check_out_photo' => $photoPath
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Check-out berhasil',
                'time' => $attendance->check_out->format('H:i')
            ]);
        } catch (\Exception $e) {
            Log::error('Check-out error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}