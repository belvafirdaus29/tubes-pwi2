@extends('layouts.app')

@section('title', 'Laporan - FaceAttend')
@section('page-title', 'Laporan Presensi')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/laporan.css') }}">
<style>
/* Fix untuk mencegah chart stretch tanpa henti */
.chart-wrapper {
    position: relative;
    height: 400px;
    width: 100%;
}

.chart-wrapper-small {
    position: relative;
    height: 300px;
    width: 100%;
}

.chart-wrapper-department {
    position: relative;
    height: 350px;
    width: 100%;
}

.chart-wrapper canvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 100% !important;
    height: 100% !important;
}
</style>
@endpush

@section('content')

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Filter Laporan</h5>
        <form method="POST" action="{{ route('reports.generate') }}" target="_blank">
            @csrf
            <input type="hidden" name="report_type" value="custom">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Departemen</label>
                    <select class="form-select" name="department_id">
                        <option value="">Semua Departemen</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Format</label>
                    <select class="form-select" name="format" required>
                        <option value="pdf">PDF</option>
                        <option value="excel">Excel</option>
                    </select>
                </div>
                <div class="col-md-12 d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-alt me-2"></i>Generate Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['total_present'] ?? 0 }}</h3>
                <p class="mb-0">Total Kehadiran</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['attendance_rate'] ?? 0 }}%</h3>
                <p class="mb-0">Persentase Kehadiran</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['total_leave'] ?? 0 }}</h3>
                <p class="mb-0">Total Izin</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['total_sick'] ?? 0 }}</h3>
                <p class="mb-0">Total Sakit</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['total_absent'] ?? 0 }}</h3>
                <p class="mb-0">Total Alpha</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Trend Kehadiran Bulanan</h5>
                <div class="chart-wrapper">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Distribusi Kehadiran</h5>
                <div class="chart-wrapper-small">
                    <canvas id="distributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Department Comparison -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Perbandingan Kehadiran per Departemen</h5>
        <div class="chart-wrapper-department">
            <canvas id="departmentChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Initialize charts with data from Laravel
const monthlyData = @json($monthlyData ?? []);
const departmentStats = @json($departmentStats ?? []);

// Trend Chart
const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Hadir',
            data: monthlyData.map(d => d.present),
            borderColor: 'rgba(6, 255, 165, 1)',
            backgroundColor: 'rgba(6, 255, 165, 0.1)',
            tension: 0.4
        }, {
            label: 'Izin',
            data: monthlyData.map(d => d.leave),
            borderColor: 'rgba(255, 190, 11, 1)',
            backgroundColor: 'rgba(255, 190, 11, 0.1)',
            tension: 0.4
        }, {
            label: 'Sakit',
            data: monthlyData.map(d => d.sick),
            borderColor: 'rgba(23, 162, 184, 1)',
            backgroundColor: 'rgba(23, 162, 184, 0.1)',
            tension: 0.4
        }, {
            label: 'Alpha',
            data: monthlyData.map(d => d.absent),
            borderColor: 'rgba(255, 0, 110, 1)',
            backgroundColor: 'rgba(255, 0, 110, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Distribution Chart
const distributionCtx = document.getElementById('distributionChart').getContext('2d');
new Chart(distributionCtx, {
    type: 'doughnut',
    data: {
        labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
        datasets: [{
            data: [
                {{ $stats['total_present'] ?? 0 }}, 
                {{ $stats['total_leave'] ?? 0 }}, 
                {{ $stats['total_sick'] ?? 0 }}, 
                {{ $stats['total_absent'] ?? 0 }}
            ],
            backgroundColor: [
                'rgba(6, 255, 165, 0.8)',
                'rgba(255, 190, 11, 0.8)',
                'rgba(23, 162, 184, 0.8)',
                'rgba(255, 0, 110, 0.8)'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Department Chart - FIX: Menggunakan data real dari database
const deptCtx = document.getElementById('departmentChart').getContext('2d');
new Chart(deptCtx, {
    type: 'bar',
    data: {
        labels: departmentStats.map(d => d.name),
        datasets: [{
            label: 'Tingkat Kehadiran (%)',
            data: departmentStats.map(d => d.attendance_rate),
            backgroundColor: 'rgba(67, 97, 238, 0.8)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    afterLabel: function(context) {
                        const index = context.dataIndex;
                        const dept = departmentStats[index];
                        return `Total Pegawai: ${dept.total_employees}`;
                    }
                }
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});
</script>
@endpush