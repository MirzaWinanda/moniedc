<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Kerusakan</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f7fa;
            font-family: 'Poppins', sans-serif;
        }
        .form-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 40px 30px;
            max-width: 800px;
            margin: 60px auto 0 auto;
        }
        .form-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 24px;
            text-align: center;
            color: #4b49ac;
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
        .form-label {
            font-weight: 600;
            color: #4b49ac;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 16px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #4b49ac;
            box-shadow: 0 0 0 0.2rem rgba(75, 73, 172, 0.25);
        }
        .btn-submit {
            background: #4b49ac;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 32px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background: #37348c;
            transform: translateY(-2px);
        }
        .photo-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
        .merchant-info {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .merchant-info h6 {
            color: #004085;
            margin-bottom: 10px;
        }
        .merchant-info p {
            margin-bottom: 5px;
            color: #004085;
        }
    </style>
</head>
<body>
    <div class="form-card">
        <div class="form-title">
            <i class="fas fa-exclamation-triangle text-warning"></i>
            Buat Laporan Kerusakan
        </div>
        
        <a href="{{ route('merchant.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        
        <!-- Informasi Merchant -->
        <div class="merchant-info">
            <h6><i class="fas fa-user"></i> Informasi Merchant</h6>
            <p><strong>Nama Toko:</strong> {{ $merchant->nama_toko }}</p>
            <p><strong>Pemilik:</strong> {{ $merchant->nama_pemilik }}</p>
            <p><strong>Alamat:</strong> {{ $merchant->alamat_toko }}</p>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <h6><i class="fas fa-exclamation-triangle"></i> Terdapat kesalahan:</h6>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="{{ route('merchant.report.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-file-alt"></i> Deskripsi Kerusakan <span class="text-danger">*</span>
                        </label>
                        <textarea 
                            class="form-control @error('deskripsi') is-invalid @enderror" 
                            id="deskripsi" 
                            name="deskripsi" 
                            rows="6" 
                            placeholder="Jelaskan detail kerusakan mesin EDC Anda..."
                            required
                        >{{ old('deskripsi') }}</textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle"></i> Berikan deskripsi yang detail tentang kerusakan yang terjadi
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="foto" class="form-label">
                            <i class="fas fa-camera"></i> Foto Kerusakan <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="file" 
                            class="form-control @error('foto') is-invalid @enderror" 
                            id="foto" 
                            name="foto" 
                            accept="image/*"
                            required
                            onchange="previewImage(this)"
                        >
                        <div class="form-text">
                            <i class="fas fa-info-circle"></i> Upload foto kerusakan mesin EDC (Maksimal 2MB)
                        </div>
                        <img id="photoPreview" class="photo-preview" alt="Preview Foto">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-lightbulb"></i> Tips Laporan yang Baik:</h6>
                        <ul class="mb-0">
                            <li>Berikan deskripsi yang jelas dan detail</li>
                            <li>Foto harus jelas dan menampilkan kerusakan</li>
                            <li>Laporan akan diproses dalam 1-2 hari kerja</li>
                            <li>Anda akan mendapat notifikasi saat teknisi ditugaskan</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Laporan
                </button>
            </div>
        </form>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('photoPreview');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
        
        // Auto-resize textarea
        document.getElementById('deskripsi').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    </script>
</body>
</html>