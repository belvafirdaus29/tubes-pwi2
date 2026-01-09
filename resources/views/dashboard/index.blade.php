<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FaceAttend</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Common CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <i class="fas fa-camera"></i>
                <span class="sidebar-text">FaceAttend</span>
            </a>
        </div>
        
        <nav class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="sidebar-item">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard
            </a>
            <a href="{{ route('pegawai') }}" class="sidebar-item">
                <i class="fas fa-users"></i>
                Pegawai
            </a>
            <a href="{{ route('presensi') }}" class="sidebar-item">
                <i class="fas fa-camera"></i>
                Presensi
            </a>
            <a href="{{ route('rekap.presensi') }}" class="sidebar-item">
                <i class="fas fa-chart-bar"></i>
                Rekap Presensi
            </a>
            <a href="{{ route('validasi.presensi') }}" class="sidebar-item">
                <i class="fas fa-chart-bar"></i>
                Rekap Presensi
            </a>
            <a href="laporan.html" class="sidebar-item">
                <i class="fas fa-file-alt"></i>
                <span class="sidebar-text">Laporan</span>
            </a>
            <a href="pengaturan.html" class="sidebar-item">
                <i class="fas fa-cog"></i>
                <span class="sidebar-text">Pengaturan</span>
            </a>
        </nav>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="topbar">
            <button class="btn btn-light toggle-sidebar" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge bg-danger">3</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">3 pegawai belum presensi</a></li>
                        <li><a class="dropdown-item" href="#">5 presensi menunggu validasi</a></li>
                        <li><a class="dropdown-item" href="#">Laporan bulanan tersedia</a></li>
                    </ul>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <img src="https://picsum.photos/seed/admin/40/40" class="rounded-circle" width="40" height="40" alt="Profile">
                        <span>Admin User</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="pengaturan.html"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.html"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Welcome Section -->
        <div class="mb-4">
            <h2>Selamat Datang, Admin!</h2>
            <p class="text-muted">Dashboard monitoring presensi pegawai hari ini</p>
        </div>
        
        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card total">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">{{ $totalPegawai }}</div>
                    <div class="stat-label">Total Pegawai</div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card hadir">
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-value">{{ $hadirHariIni }}</div>
                    <div class="stat-label">Hadir Hari Ini</div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card izin">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-value">{{ $izin }}</div>
                    <div class="stat-label">Izin/Sakit</div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card alpha">
                    <div class="stat-icon">
                        <i class="fas fa-user-times"></i>
                    </div>
                    <div class="stat-value">{{ $alpha }}</div>
                    <div class="stat-label">Alpha</div>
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
                <div class="chart-container small-chart">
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
                        <div class="activity-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>Andi Pratama</strong>
                                    <div class="activity-time">08:15 WIB - Masuk</div>
                                </div>
                                <span class="badge bg-success">Hadir</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>Siti Nurhaliza</strong>
                                    <div class="activity-time">08:22 WIB - Masuk</div>
                                </div>
                                <span class="badge bg-success">Hadir</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>Budi Santoso</strong>
                                    <div class="activity-time">08:30 WIB - Masuk</div>
                                </div>
                                <span class="badge bg-success">Hadir</span>
                            </div>
                        </div>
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
                                <tr>
                                    <td>Rina Wijaya</td>
                                    <td>08:45</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="window.location.href='validasi-presensi.html'">Validasi</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ahmad Fauzi</td>
                                    <td>09:00</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="window.location.href='validasi-presensi.html'">Validasi</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Common JavaScript -->
    <script src="assets/js/utils.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    
    <script src="assets/js/dashboard.js"></script>
</body>
</html>