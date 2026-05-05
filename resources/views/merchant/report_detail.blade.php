<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f7fa;
            font-family: 'Poppins', sans-serif;
        }
        .detail-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 40px 30px;
            max-width: 800px;
            margin: 60px auto 0 auto;
        }
        .detail-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 24px;
            text-align: center;
        }
        .btn-back {
            background: #4b49ac;
            color: #fff;
            border-radius: 8px;
            font-weight: 500;
            padding: 10px 24px;
            margin-bottom: 24px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border: none;
        }
        .btn-back:hover {
            background: #37348c;
            color: #fff;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-label {
            font-weight: 600;
            color: #4b49ac;
        }
        .info-value {
            color: #333;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-dalam_penanganan {
            background: #cce5ff;
            color: #004085;
        }
        .status-selesai {
            background: #d4edda;
            color: #155724;
        }
        .photo-section {
            margin-top: 20px;
        }
        .photo-container {
            text-align: center;
            margin-top: 15px;
        }
        .photo-container img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="detail-card">
        <div class="detail-title">Detail Laporan Kerusakan</div>
        <a href="{{ route('merchant.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        
        <div class="info-row">
            <span class="info-label">ID Laporan:</span>
            <span class="info-value">#{{ $report->id }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Status:</span>
            <span class="info-value">
                <span class="status-badge status-{{ $report->status }}">
                    {{ ucfirst($report->status) }}
                </span>
            </span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Waktu Lapor:</span>
            <span class="info-value">{{ \Illuminate\Support\Carbon::parse($report->waktu_lapor)->translatedFormat('d M Y H:i') }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Deskripsi Kerusakan:</span>
            <span class="info-value">{{ $report->deskripsi }}</span>
        </div>
        
        @if($report->foto)
        <div class="photo-section">
            <div class="info-label">Foto Kerusakan:</div>
            <div class="photo-container">
                <img src="{{ asset('storage/'.$report->foto) }}" alt="Foto Kerusakan" class="img-fluid">
            </div>
        </div>
        @endif
        
        @if($report->assignment)
        <div class="info-row">
            <span class="info-label">Teknisi:</span>
            <span class="info-value">{{ $report->assignment->technician->nama ?? 'Belum ditugaskan' }}</span>
        </div>
        
        @if($report->assignment->jadwal_kunjungan)
        <div class="info-row">
            <span class="info-label">Jadwal Kunjungan:</span>
            <span class="info-value">{{ \Illuminate\Support\Carbon::parse($report->assignment->jadwal_kunjungan)->translatedFormat('d M Y H:i') }}</span>
        </div>
        @endif
        
        @if($report->assignment->status === 'selesai')
        <div class="info-row">
            <span class="info-label">Waktu Selesai:</span>
            <span class="info-value">{{ \Illuminate\Support\Carbon::parse($report->assignment->waktu_selesai)->translatedFormat('d M Y H:i') }}</span>
        </div>
        
        @if($report->assignment->catatan_teknisi)
        <div class="info-row">
            <span class="info-label">Catatan Teknisi:</span>
            <span class="info-value">{{ $report->assignment->catatan_teknisi }}</span>
        </div>
        @endif
        
        @if($report->assignment->foto_sesudah)
        <div class="photo-section">
            <div class="info-label">Foto Setelah Perbaikan:</div>
            <div class="photo-container">
                <img src="{{ asset('storage/'.$report->assignment->foto_sesudah) }}" alt="Foto Setelah Perbaikan" class="img-fluid">
            </div>
        </div>
        @endif
        @endif
        @endif
    </div>
</body>
</html>
