@extends('layouts.app')

@section('title', 'Validasi Presensi - FaceAttend')
@section('page-title', 'Validasi Presensi')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/validasi-presensi.css') }}">
@endpush

@section('content')
<!-- Quick Actions -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Quick Actions</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h3>{{ $pendingCount }}</h3>
                        <p class="mb-0">Menunggu Validasi</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h3>{{ $todayCount }}</h3>
                        <p class="mb-0">Presensi Hari Ini</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100 h-100" onclick="approveAll()">
                    <i class="fas fa-check-double fa-2x mb-2"></i>
                    <p class="mb-0">Setujui Semua</p>
                </button>
            </div>
            <div class="col-md-3">
                <button class="btn btn-secondary w-100 h-100" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt fa-2x mb-2"></i>
                    <p class="mb-0">Refresh Data</p>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('validation.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="date" value="{{ request('date', now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Departemen</label>
                    <select class="form-select" name="department_id">
                        <option value="">Semua Departemen</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status Validasi</label>
                    <select class="form-select" name="validation_status">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('validation_status') == 'pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                        <option value="validated" {{ request('validation_status') == 'validated' ? 'selected' : '' }}>Tervalidasi</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Attendance Cards -->
<div class="row g-4">
    @forelse($attendances as $attendance)
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    @if($attendance->employee->photo)
                    <img src="{{ Storage::url($attendance->employee->photo) }}" class="rounded-circle me-3" width="50" height="50" alt="{{ $attendance->employee->name }}">
                    @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($attendance->employee->name) }}&background=4e73df&color=fff" class="rounded-circle me-3" width="50" height="50" alt="{{ $attendance->employee->name }}">
                    @endif
                    <div>
                        <h6 class="mb-0">{{ $attendance->employee->name }}</h6>
                        <small class="text-muted">{{ $attendance->employee->nip }}</small>
                    </div>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted">Departemen:</small>
                    <div>{{ $attendance->employee->department->name ?? '-' }}</div>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted">Jam Masuk:</small>
                    <div>{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}</div>
                </div>
                
                @if($attendance->check_in_photo)
                <div class="mb-3">
                    <img src="{{ Storage::url($attendance->check_in_photo) }}" class="img-fluid rounded" alt="Check-in Photo" onclick="showPhoto('{{ Storage::url($attendance->check_in_photo) }}')">
                </div>
                @endif
                
                <div class="mb-3">
                    @if($attendance->is_validated)
                    <span class="badge bg-success">Tervalidasi</span>
                    @else
                    <span class="badge bg-warning">Menunggu Validasi</span>
                    @endif
                </div>
                
                @if(!$attendance->is_validated)
                <div class="d-flex gap-2">
                    <button class="btn btn-success btn-sm flex-fill" onclick="validateAttendance({{ $attendance->id }})">
                        <i class="fas fa-check me-1"></i>Setujui
                    </button>
                    <button class="btn btn-danger btn-sm flex-fill" onclick="rejectAttendance({{ $attendance->id }})">
                        <i class="fas fa-times me-1"></i>Tolak
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Tidak ada presensi yang perlu divalidasi
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $attendances->links() }}
</div>

<!-- Photo Modal -->
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto Presensi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalPhoto" src="" class="img-fluid" alt="Attendance Photo">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/validasi-prsensi.js') }}"></script>
<script>
function showPhoto(photoUrl) {
    document.getElementById('modalPhoto').src = photoUrl;
    new bootstrap.Modal(document.getElementById('photoModal')).show();
}

async function validateAttendance(id) {
    if (!confirm('Apakah Anda yakin ingin menyetujui presensi ini?')) return;
    
    try {
        const response = await fetch(`/validation/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Presensi berhasil divalidasi', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification(result.message || 'Gagal memvalidasi presensi', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    }
}

async function rejectAttendance(id) {
    const reason = prompt('Masukkan alasan penolakan:');
    if (!reason) return;
    
    try {
        const response = await fetch(`/validation/${id}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ reason })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Presensi berhasil ditolak', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification(result.message || 'Gagal menolak presensi', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    }
}

async function approveAll() {
    if (!confirm('Apakah Anda yakin ingin menyetujui semua presensi yang menunggu validasi?')) return;
    
    try {
        const response = await fetch('/validation/bulk', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(`${result.count} presensi berhasil divalidasi`, 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showNotification(result.message || 'Gagal memvalidasi presensi', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan', 'error');
    }
}

function showNotification(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endpush