@extends('layouts.app')

@section('title', 'Presensi - FaceAttend')
@section('page-title', 'Presensi')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/presensi.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Camera Section -->
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4">
                    <i class="fas fa-camera me-2"></i>
                    Presensi Hari Ini
                </h4>
                
                <div class="camera-view mb-3">
                    <video id="webcam" autoplay playsinline style="width: 100%; border-radius: 10px;"></video>
                    <canvas id="canvas" style="display: none;"></canvas>
                </div>
                
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-success" id="startCamera" onclick="startCamera()">
                        <i class="fas fa-video me-2"></i>Mulai Kamera
                    </button>
                    <button class="btn btn-primary" id="captureBtn" onclick="capturePhoto()" disabled>
                        <i class="fas fa-camera me-2"></i>Ambil Foto & Presensi
                    </button>
                </div>
                
                <!-- Captured Preview -->
                <div id="capturedPreview" style="display: none;" class="mt-4">
                    <h5 class="mb-3">Foto Presensi Berhasil</h5>
                    <img id="capturedImage" src="" alt="Captured" style="width: 100%; border-radius: 10px;">
                    <div class="text-center mt-3">
                        <span class="status-badge hadir">
                            <i class="fas fa-check-circle me-2"></i>Presensi Berhasil
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Info Card -->
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="mb-3">
                    <i class="fas fa-user me-2"></i>Informasi Pegawai
                </h5>
                <div class="mb-2">
                    <small class="text-muted">NIP</small>
                    <div class="fw-bold">{{ auth()->user()->nip ?? '-' }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Nama</small>
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Departemen</small>
                    <div class="fw-bold">{{ auth()->user()->department->name ?? '-' }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Jabatan</small>
                    <div class="fw-bold">{{ auth()->user()->position ?? '-' }}</div>
                </div>
            </div>
        </div>
        
        <!-- Today's Status -->
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="mb-3">
                    <i class="fas fa-clock me-2"></i>Status Hari Ini
                </h5>
                <div class="mb-2">
                    <small class="text-muted">Tanggal</small>
                    <div class="fw-bold" data-current-date></div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Jam Masuk</small>
                    <div class="fw-bold" id="checkInTime">{{ $todayAttendance && $todayAttendance->check_in ? $todayAttendance->check_in->format('H:i') : '-' }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Jam Keluar</small>
                    <div class="fw-bold" id="checkOutTime">{{ $todayAttendance && $todayAttendance->check_out ? $todayAttendance->check_out->format('H:i') : '-' }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Status</small>
                    <div>
                        @if($todayAttendance)
                            @if($todayAttendance->check_out)
                                <span class="status-badge hadir">Selesai</span>
                            @else
                                <span class="status-badge hadir">Sudah Check-in</span>
                            @endif
                        @else
                            <span class="status-badge pending">Belum Presensi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Attendance -->
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">
                    <i class="fas fa-history me-2"></i>Riwayat Terakhir
                </h5>
                @forelse($recentAttendances as $attendance)
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ $attendance->date->format('l, d M Y') }}</span>
                    <span class="badge {{ $attendance->status === 'present' ? 'bg-success' : 'bg-warning' }}">
                        {{ $attendance->status === 'present' ? 'Hadir' : 'Izin' }}
                    </span>
                </div>
                @empty
                <p class="text-muted">Belum ada riwayat presensi</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/presensi.js') }}"></script>
<script>
let stream = null;
let hasCheckedIn = {{ $todayAttendance && $todayAttendance->check_in ? 'true' : 'false' }};
let hasCheckedOut = {{ $todayAttendance && $todayAttendance->check_out ? 'true' : 'false' }};

async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { facingMode: 'user' } 
        });
        
        const video = document.getElementById('webcam');
        video.srcObject = stream;
        
        document.getElementById('startCamera').disabled = true;
        document.getElementById('captureBtn').disabled = false;
        
        showNotification('Kamera berhasil diaktifkan', 'success');
    } catch (error) {
        console.error('Error accessing camera:', error);
        showNotification('Gagal mengakses kamera. Pastikan Anda memberikan izin akses kamera.', 'error');
    }
}

async function capturePhoto() {
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const context = canvas.getContext('2d');
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0);
    
    const imageData = canvas.toDataURL('image/jpeg');
    
    // Display captured image
    document.getElementById('capturedImage').src = imageData;
    document.getElementById('capturedPreview').style.display = 'block';
    
    // Stop camera
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
    
    // Submit attendance
    await submitAttendance(imageData);
}

async function submitAttendance(imageData) {
    try {
        const actionType = !hasCheckedIn ? 'check-in' : 'check-out';
        
        const formData = new FormData();
        formData.append('photo', imageData);
        formData.append('_token', '{{ csrf_token() }}');
        
        const response = await fetch(`/attendance/${actionType}`, {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(`${actionType === 'check-in' ? 'Check-in' : 'Check-out'} berhasil!`, 'success');
            
            if (actionType === 'check-in') {
                document.getElementById('checkInTime').textContent = result.time;
                hasCheckedIn = true;
            } else {
                document.getElementById('checkOutTime').textContent = result.time;
                hasCheckedOut = true;
            }
            
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            showNotification(result.message || 'Gagal melakukan presensi', 'error');
        }
    } catch (error) {
        console.error('Error submitting attendance:', error);
        showNotification('Terjadi kesalahan saat melakukan presensi', 'error');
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

// Set current date
function setCurrentDate() {
    const dateElements = document.querySelectorAll('[data-current-date]');
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateString = now.toLocaleDateString('id-ID', options);
    
    dateElements.forEach(element => {
        element.textContent = dateString;
    });
}

document.addEventListener('DOMContentLoaded', setCurrentDate);
</script>
@endpush