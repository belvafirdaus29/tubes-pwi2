@extends('layouts.app')

@section('title', 'Dashboard - FaceAttend')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .stat-card {
        background: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,.15);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .stat-card.total .stat-icon { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card.hadir .stat-icon { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
    .stat-card.izin .stat-icon { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
    .stat-card.alpha .stat-icon { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #5a5c69;
    }

    .stat-label {
        color: #858796;
        font-size: 0.875rem;
        text-transform: uppercase;
        font-weight: 600;
    }

    .chart-container {
        background: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,.15);
    }

    .activity-item {
        padding: 1rem;
        border-bottom: 1px solid #e3e6f0;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-time {
        color: #858796;
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<!-- Welcome Section -->
<div class="mb-4">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p class="text-muted">Dashboard monitoring presensi pegawai hari ini</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card total">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_employees'] }}</div>
                <div class="stat-label">Total Pegawai</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card hadir">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['present_today'] }}</div>
                <div class="stat-label">Hadir Hari Ini</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card izin">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['leave_today'] }}</div>
                <div class="stat-label">Izin/Sakit</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card alpha">
            <div class="stat-icon">
                <i class="fas fa-user-times"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['absent_today'] }}</div>
                <div class="stat-label">Alpha</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="chart-container">
            <h5 class="mb-3">Grafik Presensi Mingguan</h5>
            <canvas id="weeklyChart"></canvas>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="chart-container">
            <h5 class="mb-3">Persentase Kehadiran</h5>
            <canvas id="pieChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="chart-container">
            <h5 class="mb-3">Presensi Terbaru</h5>
            <div class="activity-list">
                @forelse($recentAttendances as $attendance)
                <div class="activity-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong>{{ $attendance->employee->name }}</strong>
                            <div class="activity-time">{{ $attendance->check_in }} WIB - Masuk</div>
                        </div>
                        <span class="badge bg-success">Hadir</span>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-3">Belum ada presensi hari ini</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="chart-container">
            <h5 class="mb-3">Menunggu Validasi</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingValidations as $validation)
                        <tr>
                            <td>{{ $validation->employee->name }}</td>
                            <td>{{ $validation->check_in }}</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>
                                <a href="{{ route('validation.index') }}" class="btn btn-sm btn-primary">Validasi</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada presensi yang menunggu validasi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Weekly Chart
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($weeklyData, 'date')) !!},
            datasets: [
                {
                    label: 'Hadir',
                    data: {!! json_encode(array_column($weeklyData, 'present')) !!},
                    backgroundColor: 'rgba(28, 200, 138, 0.8)',
                },
                {
                    label: 'Izin',
                    data: {!! json_encode(array_column($weeklyData, 'leave')) !!},
                    backgroundColor: 'rgba(246, 194, 62, 0.8)',
                },
                {
                    label: 'Alpha',
                    data: {!! json_encode(array_column($weeklyData, 'absent')) !!},
                    backgroundColor: 'rgba(231, 74, 59, 0.8)',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin/Sakit', 'Alpha'],
            datasets: [{
                data: [{{ $stats['present_today'] }}, {{ $stats['leave_today'] }}, {{ $stats['absent_today'] }}],
                backgroundColor: [
                    'rgba(28, 200, 138, 0.8)',
                    'rgba(246, 194, 62, 0.8)',
                    'rgba(231, 74, 59, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
</script>
@endpush