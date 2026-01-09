@extends('layouts.app')

@section('title', 'Dashboard Pegawai - FaceAttend')
@section('page-title', 'Dashboard Pegawai')

@section('content')
<div class="row g-4">
    <!-- Today's Attendance Card -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="fas fa-calendar-day me-2"></i>Presensi Hari Ini
                </h5>
                
                @if($todayAttendance)
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-lg bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-sign-in-alt text-success fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Check In</h6>
                                    <p class="mb-0 text-muted">
                                        {{ $todayAttendance->check_in ? \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-lg bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-sign-out-alt text-danger fs-4"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Check Out</h6>
                                    <p class="mb-0 text-muted">
                                        {{ $todayAttendance->check_out ? \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i') : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <span class="badge 
                            @if($todayAttendance->status == 'present') bg-success
                            @elseif($todayAttendance->status == 'late') bg-warning
                            @elseif($todayAttendance->status == 'leave') bg-info
                            @elseif($todayAttendance->status == 'sick') bg-secondary
                            @else bg-danger
                            @endif">
                            {{ ucfirst($todayAttendance->status) }}
                        </span>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times text-muted fs-1 mb-3"></i>
                        <p class="text-muted mb-3">Anda belum melakukan presensi hari ini</p>
                        <a href="{{ route('attendance.index') }}" class="btn btn-primary">
                            <i class="fas fa-camera me-2"></i>Presensi Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Monthly Statistics -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="avatar-lg bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-check-circle text-success fs-3"></i>
                </div>
                <h3 class="mb-1">{{ $presentDays }}</h3>
                <p class="text-muted mb-0">Hari Hadir</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="avatar-lg bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-clock text-warning fs-3"></i>
                </div>
                <h3 class="mb-1">{{ $lateDays }}</h3>
                <p class="text-muted mb-0">Hari Terlambat</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="avatar-lg bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-times-circle text-danger fs-3"></i>
                </div>
                <h3 class="mb-1">{{ $absentDays }}</h3>
                <p class="text-muted mb-0">Hari Tidak Hadir</p>
            </div>
        </div>
    </div>
    
    <!-- Recent Attendances -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="fas fa-history me-2"></i>Riwayat Presensi Terakhir
                </h5>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $attendance)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                                <td>
                                    @if($attendance->check_in)
                                        {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->check_out)
                                        {{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($attendance->status == 'present') bg-success
                                        @elseif($attendance->status == 'late') bg-warning
                                        @elseif($attendance->status == 'leave') bg-info
                                        @elseif($attendance->status == 'sick') bg-secondary
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada riwayat presensi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="text-center mt-3">
                    <a href="{{ route('attendance.index') }}" class="btn btn-outline-primary">
                        Lihat Semua Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 4rem;
    height: 4rem;
}
</style>
@endsection