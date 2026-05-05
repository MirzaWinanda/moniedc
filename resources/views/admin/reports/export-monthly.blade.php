<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan - MONIEDC</title>
    <style>
        @media print {
            body { margin: 0; padding: 20px; font-family: Arial, sans-serif; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4b49ac;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #4b49ac;
            margin: 0;
            font-size: 24px;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .month-info {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .month-info h2 {
            color: #004085;
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #4b49ac;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background-color: #4b49ac;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-pending {
            background: #ffc107;
            color: #333;
        }
        
        .status-dalam_penanganan {
            background: #17a2b8;
            color: white;
        }
        
        .status-selesai {
            background: #28a745;
            color: white;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4b49ac;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-button:hover {
            background: #37348c;
        }
        
        .summary-section {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .summary-section h3 {
            color: #856404;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
        }
        
        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 3px;
        }
        
        .summary-number {
            font-size: 18px;
            font-weight: bold;
            color: #856404;
        }
        
        .summary-label {
            font-size: 12px;
            color: #856404;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Laporan Bulanan
    </button>
    
    <div class="header">
        <h1>MONIEDC - Monitoring EDC BSI</h1>
        <p>Laporan Bulanan Kerusakan EDC</p>
        <p>Periode: {{ $monthName }}</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
    
    <div class="month-info">
        <h2>📊 Ringkasan Laporan {{ $monthName }}</h2>
        <p>Laporan ini berisi data kerusakan EDC yang dilaporkan pada periode {{ $monthName }}.</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $reports->count() }}</div>
            <div class="stat-label">Total Laporan</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $reports->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Laporan Baru</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $reports->where('status', 'dalam_penanganan')->count() }}</div>
            <div class="stat-label">Dalam Penanganan</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $reports->where('status', 'selesai')->count() }}</div>
            <div class="stat-label">Selesai</div>
        </div>
    </div>
    
    <div class="summary-section">
        <h3>📈 Analisis Performa</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-number">
                    {{ $reports->count() > 0 ? round(($reports->where('status', 'selesai')->count() / $reports->count()) * 100, 1) : 0 }}%
                </div>
                <div class="summary-label">Tingkat Penyelesaian</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $reports->unique('merchant_id')->count() }}</div>
                <div class="summary-label">Merchant Terlibat</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">{{ $reports->unique('assignment.technician_id')->count() }}</div>
                <div class="summary-label">Teknisi Aktif</div>
            </div>
            <div class="summary-item">
                <div class="summary-number">
                    {{ $reports->where('status', 'selesai')->count() > 0 ? 
                        $reports->where('status', 'selesai')->avg(function($report) {
                            return $report->assignment && $report->assignment->waktu_selesai ? 
                                \Carbon\Carbon::parse($report->waktu_lapor)->diffInHours($report->assignment->waktu_selesai) : 0;
                        }) : 0 }} jam
                </div>
                <div class="summary-label">Rata-rata Waktu Penyelesaian</div>
            </div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Merchant</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Waktu Lapor</th>
                <th>Teknisi</th>
                <th>Waktu Selesai</th>
                <th>Durasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $index => $report)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $report->merchant->nama_toko ?? '-' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($report->deskripsi, 50) }}</td>
                <td>
                    @if($report->status == 'pending')
                        <span class="status-badge status-pending">Baru</span>
                    @elseif($report->status == 'dalam_penanganan')
                        <span class="status-badge status-dalam_penanganan">Dalam Penanganan</span>
                    @elseif($report->status == 'selesai')
                        <span class="status-badge status-selesai">Selesai</span>
                    @else
                        <span class="status-badge">{{ $report->status }}</span>
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($report->waktu_lapor)->format('d/m/Y H:i') }}</td>
                <td>{{ $report->assignment->technician->nama ?? '-' }}</td>
                <td>
                    @if($report->assignment && $report->assignment->waktu_selesai)
                        {{ \Carbon\Carbon::parse($report->assignment->waktu_selesai)->format('d/m/Y H:i') }}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($report->assignment && $report->assignment->waktu_selesai)
                        {{ \Carbon\Carbon::parse($report->waktu_lapor)->diffForHumans($report->assignment->waktu_selesai, true) }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Tidak ada laporan pada periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Laporan bulanan ini dibuat secara otomatis oleh sistem MONIEDC</p>
        <p>© {{ date('Y') }} MONIEDC - Monitoring EDC BSI. All rights reserved.</p>
    </div>
    
    <script>
        // Auto print when page loads
        window.onload = function() {
            // Uncomment the line below to auto-print
            // window.print();
        };
    </script>
</body>
</html>







