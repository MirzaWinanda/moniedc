<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Merchant</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo bsi.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f4f7fa;
            font-family: 'Poppins', sans-serif;
        }
        .profile-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 40px 30px;
            max-width: 500px;
            margin: 60px auto 0 auto;
        }
        .profile-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 24px;
            text-align: center;
        }
        .profile-info {
            font-size: 1.1rem;
            margin-bottom: 18px;
        }
        .profile-label {
            font-weight: 600;
            color: #4b49ac;
            min-width: 120px;
            display: inline-block;
        }
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #4b49ac;
            display: block;
            margin: 0 auto 20px auto;
        }
        .btn-back {
            background: #4b49ac;
            color: #fff;
            border-radius: 8px;
            font-weight: 500;
            padding: 10px 24px;
            margin-top: 24px;
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
        }
        .btn-back:hover {
            background: #37348c;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($merchant->foto)
            <img src="{{ asset('storage/'.$merchant->foto) }}" class="profile-avatar" alt="Avatar">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode($merchant->nama_pemilik) }}&background=4b49ac&color=fff" class="profile-avatar" alt="Avatar">
        @endif
        <div class="profile-title">Profil Saya</div>
        <div class="profile-info"><span class="profile-label">Nama Toko:</span> {{ $merchant->nama_toko }}</div>
        <div class="profile-info"><span class="profile-label">TID:</span> {{ $merchant->id_mesin }}</div>
        <div class="profile-info"><span class="profile-label">Alamat Toko:</span> {{ $merchant->alamat_toko }}</div>
        <div class="profile-info"><span class="profile-label">Pemilik/PIC:</span> {{ $merchant->nama_pemilik }}</div>
        <div class="profile-info"><span class="profile-label">Email:</span> {{ $merchant->email }}</div>
        <div class="profile-info"><span class="profile-label">No HP:</span> {{ $merchant->no_hp }}</div>
        
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('merchant.dashboard') }}" class="btn-back flex-fill">Kembali ke Dashboard</a>
            <button class="btn btn-outline-primary flex-fill" data-bs-toggle="modal" data-bs-target="#changePhotoModal">
                <i class="fas fa-camera"></i> Ganti Foto
            </button>
        </div>
        
        <!-- Logout via sidebar only -->
    </div>

    <!-- Change Photo Modal -->
    <div class="modal fade" id="changePhotoModal" tabindex="-1" aria-labelledby="changePhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePhotoModalLabel">Ganti Foto Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('merchant.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="foto" class="form-label">Pilih Foto Baru</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preview:</label>
                            <div id="imagePreview" class="text-center" style="display: none;">
                                <img id="preview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview functionality
        document.getElementById('foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            const previewDiv = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewDiv.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                previewDiv.style.display = 'none';
            }
        });
    </script>
</body>
</html>