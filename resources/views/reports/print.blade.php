<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Presensi - {{ $startDate->format('d/m/Y') }} s/d {{ $endDate->format('d/m/Y') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            margin: 3px 0;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 5px;
            text-align: center;
        }
        
        .stat-card.success {
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        
        .stat-card.primary {
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        
        .stat-card.warning {
            background-color: #fff3cd;
            border-color: #ffeaa7;
        }
        
        .stat-card.info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        
        .stat-card.danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        
        .stat-card h3 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            font-size: 10px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table thead {
            background-color: #f8f9fa;
        }
        
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }
        
        table th {
            font-weight: bold;
            font-size: 11px;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status.present {
            background-color: #28a745;
            color: white;
        }
        
        .status.leave {
            background-color: #ffc107;
            color: #333;
        }
        
        .status.sick {
            background-color: #17a2b8;
            color: white;
        }
        
        .status.absent {
            background-color: #dc3545;
            color: white;
        }
        
        .status.pending {
            background-color: #6c757d;
            color: white;
        }
        
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PRESENSI KARYAWAN</h1>
        <p>Periode: {{ $startDate->format('d F Y') }} s/d {{ $endDate->format('d F Y') }}</p>
        <p>Tanggal Generate: {{ now()->format('d F Y H:i:s') }}</p>
    </div>
    
    <div class="stats">
        <div class="stat-card success">
            <h3>{{ $stats['total_present'] }}</h3>
            <p>Total Kehadiran</p>
        </div>
        <div class="stat-card primary">
            <h3>{{ $stats['attendance_rate'] }}%</h3>
            <p>Persentase Kehadiran</p>
        </div>
        <div class="stat-card warning">
            <h3>{{ $stats['total_leave'] }}</h3>
            <p>Total Izin</p>
        </div>
        <div class="stat-card info">
            <h3>{{ $stats['total_sick'] }}</h3>
            <p>Total Sakit</p>
        </div>
        <div class="stat-card danger">
            <h3>{{ $stats['total_absent'] }}</h3>
            <p>Total Alpha</p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 12%">Tanggal</th>
                <th style="width: 20%">Nama Karyawan</th>
                <th style="width: 18%">Departemen</th>
                <th style="width: 12%">Check In</th>
                <th style="width: 12%">Check Out</th>
                <th style="width: 11%">Status</th>
                <th style="width: 10%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $attendance)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $attendance->date->format('d/m/Y') }}</td>
                <td>{{ $attendance->employee->name ?? '-' }}</td>
                <td>{{ $attendance->employee->department->name ?? '-' }}</td>
                <td>{{ $attendance->check_in ? $attendance->check_in->format('H:i:s') : '-' }}</td>
                <td>{{ $attendance->check_out ? $attendance->check_out->format('H:i:s') : '-' }}</td>
                <td>
                    @if($attendance->status === 'present')
                        <span class="status present">Hadir</span>
                    @elseif($attendance->status === 'leave')
                        <span class="status leave">Izin</span>
                    @elseif($attendance->status === 'sick')
                        <span class="status sick">Sakit</span>
                    @else
                        <span class="status absent">Alpha</span>
                    @endif
                </td>
                <td>{{ $attendance->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px;">
                    Tidak ada data presensi untuk periode ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Total Data: {{ $attendances->count() }} record</p>
        <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
    </div>
    
    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            <i class="fas fa-print"></i> Cetak / Save as PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; margin-left: 10px;">
            Tutup
        </button>
    </div>
</body>
</html>