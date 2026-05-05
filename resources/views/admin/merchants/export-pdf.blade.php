<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Merchant Disetujui</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4b49ac;
            padding-bottom: 15px;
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
        .summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            color: #28a745;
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
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .new-merchant {
            background-color: #fff3cd !important;
            border-left: 3px solid #ffc107;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MONIEDC - Monitoring EDC BSI</h1>
        <p>Daftar Merchant yang Telah Disetujui</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <h3>Ringkasan</h3>
        <p><strong>Total Merchant Disetujui:</strong> {{ $merchants->count() }}</p>
        <p><strong>Disetujui Hari Ini:</strong> {{ $merchants->where('updated_at', '>=', now()->startOfDay())->count() }}</p>
        <p><strong>Disetujui Minggu Ini:</strong> {{ $merchants->where('updated_at', '>=', now()->startOfWeek())->count() }}</p>
        <p><strong>Disetujui Bulan Ini:</strong> {{ $merchants->where('updated_at', '>=', now()->startOfMonth())->count() }}</p>
    </div>

    @if($merchants->isEmpty())
        <div style="text-align: center; padding: 50px; color: #666;">
            <h3>Tidak ada merchant yang disetujui</h3>
            <p>Belum ada merchant yang disetujui oleh administrator.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Toko</th>
                    <th>Nama Pemilik</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alamat Toko</th>
                    <th>ID Mesin</th>
                    <th>Tanggal Disetujui</th>
                    <th>Admin Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($merchants as $index => $merchant)
                <tr class="{{ $merchant->updated_at->diffInHours(now()) <= 24 ? 'new-merchant' : '' }}">
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $merchant->nama_toko }}</strong></td>
                    <td>{{ $merchant->nama_pemilik }}</td>
                    <td>{{ $merchant->email }}</td>
                    <td>{{ $merchant->no_hp }}</td>
                    <td>{{ $merchant->alamat_toko }}</td>
                    <td>{{ $merchant->id_mesin }}</td>
                    <td>{{ $merchant->updated_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $merchant->admin_notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh sistem MONIEDC</p>
        <p>&copy; {{ date('Y') }} Bank Syariah Indonesia - Monitoring EDC System</p>
    </div>

    <script>
        // Auto print when page loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>












