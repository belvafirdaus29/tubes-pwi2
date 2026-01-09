@extends('layouts.app')

@section('title', 'Rekap Presensi - FaceAttend')
@section('page-title', 'Rekap Presensi')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/rekap-presensi.css') }}">
<style>
.action-btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>
@endpush

@section('content')
<!-- Action Bar -->
<div class="d-flex justify-content-end gap-2 mb-4">
    <button class="btn btn-success" onclick="exportToExcel()">
        <i class="fas fa-file-excel me-2"></i>Export Excel
    </button>
    <button class="btn btn-danger" onclick="exportToPDF()">
        <i class="fas fa-file-pdf me-2"></i>Export PDF
    </button>
    <button class="btn btn-primary" onclick="printReport()">
        <i class="fas fa-print me-2"></i>Cetak
    </button>
</div>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Filter Presensi</h5>
        <form method="GET" action="{{ route('attendance-recap.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Rentang Tanggal</label>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="date" class="form-control" name="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                        <span>sampai</span>
                        <input type="date" class="form-control" name="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}">
                    </div>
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
                    <label class="form-label">Status Presensi</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Hadir</option>
                        <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>Izin</option>
                        <option value="sick" {{ request('status') == 'sick' ? 'selected' : '' }}>Sakit</option>
                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Terapkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card hadir">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-value">{{ $stats['total_present'] }}</div>
            <div class="stat-label">Total Hadir</div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card izin">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-value">{{ $stats['total_leave'] }}</div>
            <div class="stat-label">Total Izin/Sakit</div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card alpha">
            <div class="stat-icon">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="stat-value">{{ $stats['total_absent'] }}</div>
            <div class="stat-label">Total Alpha</div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Departemen</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->date->format('d/m/Y') }}</td>
                        <td>{{ $attendance->employee->name }}</td>
                        <td>{{ $attendance->employee->nip }}</td>
                        <td>{{ $attendance->employee->department->name ?? '-' }}</td>
                        <td>{{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}</td>
                        <td>{{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}</td>
                        <td>
                            @if($attendance->check_in_photo)
                            <button class="btn btn-sm btn-info" onclick="showPhoto('{{ Storage::url($attendance->check_in_photo) }}')">
                                <i class="fas fa-image"></i>
                            </button>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            @if($attendance->status === 'present')
                            <span class="badge bg-success">Hadir</span>
                            @elseif($attendance->status === 'leave')
                            <span class="badge bg-warning">Izin</span>
                            @elseif($attendance->status === 'sick')
                            <span class="badge bg-info">Sakit</span>
                            @else
                            <span class="badge bg-danger">Alpha</span>
                            @endif
                        </td>
                        <td>{{ $attendance->notes ?? '-' }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning action-btn" onclick="editStatus({{ $attendance->id }}, '{{ $attendance->status }}', '{{ $attendance->notes }}', '{{ $attendance->employee->name }}')">
                                <i class="fas fa-edit"></i> Ubah
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data presensi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $attendances->links() }}
        </div>
    </div>
</div>

<!-- Photo Modal -->
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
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

<!-- Edit Status Modal -->
<div class="modal fade" id="editStatusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Status Presensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStatusForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="attendanceId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pegawai</label>
                        <p id="employeeName" class="text-muted"></p>
                    </div>

                    <div class="mb-3">
                        <label for="statusSelect" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="statusSelect" required>
                            <option value="">Pilih Status</option>
                            <option value="present">Hadir</option>
                            <option value="leave">Izin</option>
                            <option value="sick">Sakit</option>
                            <option value="absent">Alpha</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="notesInput" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="notesInput" rows="3" placeholder="Masukkan keterangan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/rekap-presensi.js') }}"></script>
<script>
function showPhoto(photoUrl) {
    document.getElementById('modalPhoto').src = photoUrl;
    new bootstrap.Modal(document.getElementById('photoModal')).show();
}

function editStatus(attendanceId, currentStatus, currentNotes, employeeName) {
    document.getElementById('attendanceId').value = attendanceId;
    document.getElementById('employeeName').textContent = employeeName;
    document.getElementById('statusSelect').value = currentStatus;
    document.getElementById('notesInput').value = currentNotes || '';
    
    new bootstrap.Modal(document.getElementById('editStatusModal')).show();
}

document.getElementById('editStatusForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const attendanceId = document.getElementById('attendanceId').value;
    const status = document.getElementById('statusSelect').value;
    const notes = document.getElementById('notesInput').value;
    
    if (!status) {
        alert('Silakan pilih status presensi');
        return;
    }
    
    try {
        const response = await fetch(`/attendance-recap/${attendanceId}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status, notes })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Status presensi berhasil diubah');
            bootstrap.Modal.getInstance(document.getElementById('editStatusModal')).hide();
            location.reload();
        } else {
            alert('Gagal mengubah status: ' + (data.message || 'Terjadi kesalahan'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengubah status');
    }
});
</script>
@endpush