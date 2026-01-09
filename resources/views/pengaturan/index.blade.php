@extends('layouts.app')

@section('title', 'Pengaturan - FaceAttend')
@section('page-title', 'Pengaturan')

@section('content')
<!-- Action Bar -->
<div class="d-flex justify-content-end mb-4">
    <button class="btn btn-primary" onclick="saveAllSettings()">
        <i class="fas fa-save me-2"></i>Simpan Semua
    </button>
</div>

<form method="POST" action="{{ route('settings.update') }}">
    @csrf
    
    <!-- General Settings -->
    <div class="settings-section">
        <h5 class="mb-4">
            <i class="fas fa-cog me-2"></i>Pengaturan Umum
        </h5>
        
        <div class="row g-3">
            <div class="col-md-6">
                <div class="settings-item">
                    <div class="settings-label">Nama Perusahaan</div>
                    <div class="settings-description">Nama perusahaan yang akan ditampilkan di sistem</div>
                    <input type="text" class="form-control" name="company_name" value="{{ $settings['company_name'] ?? 'PT. FaceAttend Indonesia' }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="settings-item">
                    <div class="settings-label">Zona Waktu</div>
                    <div class="settings-description">Zona waktu untuk sistem presensi</div>
                    <select class="form-select" name="timezone">
                        <option value="Asia/Jakarta" {{ ($settings['timezone'] ?? 'Asia/Jakarta') == 'Asia/Jakarta' ? 'selected' : '' }}>WIB (GMT+7)</option>
                        <option value="Asia/Makassar" {{ ($settings['timezone'] ?? '') == 'Asia/Makassar' ? 'selected' : '' }}>WITA (GMT+8)</option>
                        <option value="Asia/Jayapura" {{ ($settings['timezone'] ?? '') == 'Asia/Jayapura' ? 'selected' : '' }}>WIT (GMT+9)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance Settings -->
    <div class="settings-section">
        <h5 class="mb-4">
            <i class="fas fa-clock me-2"></i>Pengaturan Presensi
        </h5>
        
        <div class="row g-3">
            <div class="col-md-6">
                <div class="settings-item">
                    <div class="settings-label">Jam Masuk</div>
                    <div class="settings-description">Waktu mulai presensi masuk</div>
                    <input type="time" class="form-control" name="check_in_time" value="{{ $settings['check_in_time'] ?? '08:00' }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="settings-item">
                    <div class="settings-label">Jam Keluar</div>
                    <div class="settings-description">Waktu selesai presensi keluar</div>
                    <input type="time" class="form-control" name="check_out_time" value="{{ $settings['check_out_time'] ?? '17:00' }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="settings-item">
                    <div class="settings-label">Toleransi Keterlambatan</div>
                    <div class="settings-description">Maksimal keterlambatan yang diizinkan (menit)</div>
                    <input type="number" class="form-control" name="late_tolerance" value="{{ $settings['late_tolerance'] ?? 15 }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="settings-item">
                    <div class="settings-label">Lokasi Presensi</div>
                    <div class="settings-description">Aktifkan presensi berdasarkan lokasi</div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="location_based" id="locationBased" {{ ($settings['location_based'] ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="locationBased">Aktifkan</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification Settings -->
    <div class="settings-section">
        <h5 class="mb-4">
            <i class="fas fa-bell me-2"></i>Pengaturan Notifikasi
        </h5>
        
        <div class="settings-item">
            <div class="settings-label">Notifikasi Email</div>
            <div class="settings-description">Kirim notifikasi ke email untuk presensi penting</div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="email_notifications" id="emailNotifications" {{ ($settings['email_notifications'] ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="emailNotifications">Aktifkan</label>
            </div>
        </div>
        
        <div class="settings-item">
            <div class="settings-label">Notifikasi Presensi Masuk</div>
            <div class="settings-description">Notifikasi saat pegawai melakukan presensi masuk</div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="checkin_notification" id="checkInNotification" {{ ($settings['checkin_notification'] ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="checkInNotification">Aktifkan</label>
            </div>
        </div>
        
        <div class="settings-item">
            <div class="settings-label">Notifikasi Keterlambatan</div>
            <div class="settings-description">Notifikasi saat pegawai terlambat</div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="late_notification" id="lateNotification" {{ ($settings['late_notification'] ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="lateNotification">Aktifkan</label>
            </div>
        </div>
    </div>
    
    <!-- Department Management -->
    <div class="settings-section">
        <h5 class="mb-4">
            <i class="fas fa-building me-2"></i>Manajemen Departemen
        </h5>
        
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#departmentModal">
            <i class="fas fa-plus me-2"></i>Tambah Departemen
        </button>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Departemen</th>
                        <th>Kode</th>
                        <th>Jumlah Pegawai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                    <tr>
                        <td>{{ $dept->name }}</td>
                        <td>{{ $dept->code }}</td>
                        <td>{{ $dept->employees_count }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-info" onclick="editDepartment({{ $dept->id }}, '{{ $dept->name }}', '{{ $dept->code }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteDepartment({{ $dept->id }})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada departemen</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="text-end">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-save me-2"></i>Simpan Semua Pengaturan
        </button>
    </div>
</form>

<!-- Add Department Modal -->
<div class="modal fade" id="departmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Departemen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('settings.departments.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Departemen</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Departemen</label>
                        <input type="text" class="form-control" name="code" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="modal fade" id="editDepartmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Departemen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editDepartmentForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Departemen</label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Departemen</label>
                        <input type="text" class="form-control" name="code" id="edit_code" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/pengaturan.js') }}"></script>
<script>
function saveAllSettings() {
    document.querySelector('form').submit();
}

function editDepartment(id, name, code, description) {
    // Set form action URL
    document.getElementById('editDepartmentForm').action = `/settings/departments/${id}`;
    
    // Fill form fields
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_code').value = code;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editDepartmentModal'));
    modal.show();
}

function deleteDepartment(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus departemen ini?')) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/settings/departments/${id}`;
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'DELETE';
    
    form.appendChild(csrfToken);
    form.appendChild(methodField);
    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush