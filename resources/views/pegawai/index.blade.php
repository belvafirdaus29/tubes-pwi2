@extends('layouts.app')

@section('title', 'Data Pegawai - FaceAttend')
@section('page-title', 'Data Pegawai')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pegawai.css') }}">
<style>
.password-cell {
    font-family: monospace;
    font-size: 0.9rem;
}
.password-toggle {
    cursor: pointer;
    color: #6c757d;
    margin-left: 5px;
}
.password-toggle:hover {
    color: #495057;
}
</style>
@endpush

@section('content')
<!-- Action Bar -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#pegawaiModal" onclick="resetForm()">
        <i class="fas fa-plus me-2"></i>Tambah Pegawai
    </button>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari nama atau NIP..." id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="departmentFilter">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                    <i class="fas fa-redo me-2"></i>Reset
                </button>
            </div>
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
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Password Login</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pegawaiTableBody">
                    @forelse($employees as $index => $employee)
                    <tr>
                        <td>{{ $employees->firstItem() + $index }}</td>
                        <td>
                            @if($employee->photo)
                            <img src="{{ Storage::url($employee->photo) }}" class="rounded-circle" width="40" height="40" alt="{{ $employee->name }}">
                            @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=4e73df&color=fff" class="rounded-circle" width="40" height="40" alt="{{ $employee->name }}">
                            @endif
                        </td>
                        <td>{{ $employee->nip }}</td>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->department->name ?? '-' }}</td>
                        <td>{{ $employee->position }}</td>
                        <td class="password-cell">
                            <span class="password-hidden" id="pwd-{{ $employee->id }}">••••••••</span>
                            <span class="password-shown" id="pwd-show-{{ $employee->id }}" style="display: none;">{{ $employee->plain_password ?? '123456' }}</span>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword({{ $employee->id }})" id="eye-{{ $employee->id }}" title="Tampilkan password"></i>
                        </td>
                        <td>
                            <span class="badge {{ $employee->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $employee->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="editEmployee({{ $employee->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteEmployee({{ $employee->id }})" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data pegawai</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $employees->links() }}
        </div>
    </div>
</div>

<!-- Pegawai Modal -->
<div class="modal fade" id="pegawaiModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus me-2"></i>Tambah Pegawai Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="pegawaiForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="employee_id" id="employeeId">
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nip" id="nip" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" id="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="tel" class="form-control" name="phone" id="phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Departemen <span class="text-danger">*</span></label>
                            <select class="form-select" name="department_id" id="department_id" required>
                                <option value="">Pilih Departemen</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="position" id="position" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Bergabung</label>
                            <input type="date" class="form-control" name="join_date" id="join_date">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="active">Aktif</option>
                                <option value="inactive">Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password Login</label>
                            <input type="text" class="form-control" name="password" id="password" placeholder="Kosongkan jika tidak ingin mengubah">
                            <small class="text-muted">Default password: 123456</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Foto Pegawai</label>
                            <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="address" id="address" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/pegawai.js') }}"></script>
<script>
function togglePassword(id) {
    const hiddenSpan = document.getElementById(`pwd-${id}`);
    const shownSpan = document.getElementById(`pwd-show-${id}`);
    const eyeIcon = document.getElementById(`eye-${id}`);
    
    if (hiddenSpan.style.display === 'none') {
        hiddenSpan.style.display = 'inline';
        shownSpan.style.display = 'none';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
        eyeIcon.title = 'Tampilkan password';
    } else {
        hiddenSpan.style.display = 'none';
        shownSpan.style.display = 'inline';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
        eyeIcon.title = 'Sembunyikan password';
    }
}

function resetForm() {
    document.getElementById('pegawaiForm').reset();
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('employeeId').value = '';
    document.getElementById('pegawaiForm').action = '{{ route("employees.store") }}';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Tambah Pegawai Baru';
}

async function editEmployee(id) {
    try {
        const response = await fetch(`/employees/${id}`);
        const employee = await response.json();
        
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('employeeId').value = employee.id;
        document.getElementById('pegawaiForm').action = `/employees/${id}`;
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit me-2"></i>Edit Pegawai';
        
        document.getElementById('nip').value = employee.nip;
        document.getElementById('name').value = employee.name;
        document.getElementById('email').value = employee.email;
        document.getElementById('phone').value = employee.phone || '';
        document.getElementById('department_id').value = employee.department_id;
        document.getElementById('position').value = employee.position;
        document.getElementById('join_date').value = employee.join_date;
        document.getElementById('status').value = employee.status;
        document.getElementById('address').value = employee.address || '';
        document.getElementById('password').value = '';
        
        new bootstrap.Modal(document.getElementById('pegawaiModal')).show();
    } catch (error) {
        console.error('Error:', error);
        alert('Gagal memuat data pegawai');
    }
}

function deleteEmployee(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pegawai ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/employees/${id}`;
        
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
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', debounce(function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#pegawaiTableBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}, 300));

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
</script>
@endpush