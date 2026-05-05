<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f4f7fa;
            font-family: 'Poppins', sans-serif;
        }
        .history-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 40px 30px;
            max-width: 900px;
            margin: 60px auto 0 auto;
        }
        .history-title {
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
        .table thead th {
            background: #4b49ac;
            color: #fff;
            font-weight: 600;
            border: none;
        }
        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #f4f7fa;
        }
        .table-bordered {
            border-radius: 12px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="history-card">
        <div class="history-title">Riwayat Laporan Kerusakan</div>
        <a href="{{ route('merchant.dashboard') }}" class="btn-back">Kembali ke Dashboard</a>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Waktu Lapor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $i => $report)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $report->deskripsi }}</td>
                        <td>
                            @if($report->foto)
                                <a href="{{ asset('storage/'.$report->foto) }}" target="_blank">Lihat Foto</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ ucfirst($report->status) }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($report->waktu_lapor)->translatedFormat('d M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">Belum ada laporan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 