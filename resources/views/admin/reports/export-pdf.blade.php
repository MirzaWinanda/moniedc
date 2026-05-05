<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - MONIEDC</title>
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
        
        .info-section {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .info-section h3 {
            margin: 0 0 10px 0;
            color: #4b49ac;
            font-size: 16px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .info-label {
            font-weight: bold;
            color: #333;
        }
        
        .info-value {
            color: #666;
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
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak PDF
    </button>
    
    <div class="header">
        <h1>MONIEDC - Monitoring EDC BSI</h1>
        <p>Riwayat Laporan Kerusakan</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
    
    <div class="info-section">
        <h3>Informasi Laporan</h3>
        <div class="info-row">
            <span class="info-label">Total Laporan:</span>
            <span class="info-value">{{ $reports->count() }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Laporan Baru:</span>
            <span class="info-value">{{ $reports->where('status', 'pending')->count() }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Dalam Penanganan:</span>
            <span class="info-value">{{ $reports->where('status', 'dalam_penanganan')->count() }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Selesai:</span>
            <span class="info-value">{{ $reports->where('status', 'selesai')->count() }}</span>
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
                <th>Alamat</th>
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
                <td>{{ \Illuminate\Support\Str::limit($report->merchant->alamat_toko ?? '-', 30) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada laporan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem MONIEDC</p>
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







