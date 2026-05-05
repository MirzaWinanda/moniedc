@php
    use Illuminate\Support\Carbon;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas Teknisi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7fa; font-family: 'Poppins', sans-serif; }
        .main-content { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 32px 24px; }
        .detail-title { font-size: 1.5rem; font-weight: 700; color: #4b49ac; margin-bottom: 24px; }
        .detail-label { font-weight: 600; color: #4b49ac; }
        .detail-value { margin-bottom: 12px; }
        .badge-status { font-size: 1rem; }
        .badge-aktif { background: #17a2b8; color: #fff; }
        .badge-selesai { background: #28a745; color: #fff; }
        .foto-laporan { max-width: 220px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-bottom: 18px; }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="detail-title mb-4">Detail Tugas Teknisi</div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="detail-label">Merchant</div>
                <div class="detail-value">{{ $report->merchant->nama_toko ?? '-' }}</div>
                <div class="detail-label">TID</div>
                <div class="detail-value">{{ $report->merchant->id_mesin ?? '-' }}</div>
                <div class="detail-label">Alamat Toko</div>
                <div class="detail-value">{{ $report->merchant->alamat_toko ?? '-' }}</div>
                <div class="detail-label">Nama Pemilik</div>
                <div class="detail-value">{{ $report->merchant->nama_pemilik ?? '-' }}</div>
                <div class="detail-label">No HP</div>
                <div class="detail-value">{{ $report->merchant->no_hp ?? '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    @if($assignment->status=='aktif')
                        <span class="badge badge-status badge-aktif">Aktif</span>
                    @elseif($assignment->status=='selesai')
                        <span class="badge badge-status badge-selesai">Selesai</span>
                    @else
                        <span class="badge bg-secondary">-</span>
                    @endif
                </div>
                <div class="detail-label">Jadwal Kunjungan</div>
                <div class="detail-value">{{ Carbon::parse($assignment->jadwal_kunjungan)->translatedFormat('d M Y H:i') }}</div>
                <div class="detail-label">Foto Kerusakan</div>
                <div class="detail-value">
                    @if($report->foto)
                        <img src="{{ asset('storage/'.$report->foto) }}" class="foto-laporan" alt="Foto Kerusakan">
                    @else
                        <span class="text-muted">Tidak ada foto</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="mb-3">
            <div class="detail-label">Deskripsi Kerusakan</div>
            <div class="detail-value">{{ $report->deskripsi }}</div>
        </div>
        @if($assignment->status=='aktif' && !$assignment->konfirmasi)
        <form action="{{ route('teknisi.konfirmasi', $assignment->id) }}" method="post" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-success">Saya akan tangani</button>
        </form>
        @elseif($assignment->status=='aktif' && $assignment->konfirmasi)
        <div class="alert alert-info">
            <h6><i class="fas fa-tools"></i> Form Penyelesaian Tugas</h6>
            <p class="mb-0">Silakan lengkapi dokumentasi perbaikan dan kirim laporan penyelesaian.</p>
        </div>
        
        <!-- Form untuk melengkapi dokumentasi -->
        <form action="{{ route('teknisi.selesai', $assignment->id) }}" method="post" enctype="multipart/form-data" class="mt-4">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">📷 Foto Sebelum Perbaikan (Opsional)</label>
                        <input type="file" name="foto_sebelum" class="form-control" accept="image/*">
                        <small class="text-muted">Foto kondisi mesin sebelum diperbaiki</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">📷 Foto Sesudah Perbaikan <span class="text-danger">*</span></label>
                        <input type="file" name="foto_sesudah" class="form-control" accept="image/*" required>
                        <small class="text-muted">Foto kondisi mesin setelah diperbaiki (wajib)</small>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">📝 Catatan Teknisi <span class="text-danger">*</span></label>
                <textarea name="catatan_teknisi" class="form-control" rows="4" required placeholder="Jelaskan secara detail:
- Masalah yang ditemukan
- Tindakan yang dilakukan  
- Kondisi mesin setelah perbaikan
- Saran untuk merchant (jika ada)"></textarea>
                <small class="text-muted">Minimal 10 karakter. Jelaskan dengan detail pekerjaan yang telah dilakukan.</small>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Selesaikan Tugas & Kirim Laporan
                </button>
                <a href="{{ route('teknisi.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
        
        <!-- Form lama untuk tindakan sementara (backup) -->
        <hr class="my-4">
        <details>
            <summary class="btn btn-outline-secondary btn-sm">Form Tindakan Sementara</summary>
            <form action="{{ route('teknisi.tindakan', $assignment->id) }}" method="post" enctype="multipart/form-data" class="mt-3">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Deskripsi Tindakan</label>
                    <textarea name="deskripsi_tindakan" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status Mesin</label>
                    <select name="status_mesin" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="berfungsi_baik">Berfungsi Baik</option>
                        <option value="masih_rusak">Masih Rusak</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Komentar Tambahan (Opsional)</label>
                    <textarea name="komentar" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Dokumentasi (Opsional)</label>
                    <input type="file" name="dokumentasi" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-outline-primary">Submit Tindakan Sementara</button>
            </form>
        </details>
        @elseif($assignment->status=='selesai')
        <div class="alert alert-success mt-4">
            <h6><i class="fas fa-check-circle"></i> Tugas Selesai</h6>
            <p class="mb-0">Tugas ini sudah selesai. Terima kasih atas kerja keras Anda!</p>
            @if($assignment->waktu_selesai)
                <small class="text-muted">Diselesaikan pada: {{ \Carbon\Carbon::parse($assignment->waktu_selesai)->translatedFormat('d M Y H:i') }}</small>
            @endif
        </div>
        
        <!-- Tampilkan dokumentasi -->
        @if($assignment->catatan_teknisi || $assignment->foto_sebelum || $assignment->foto_sesudah)
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-file-alt"></i> Dokumentasi Perbaikan</h6>
            </div>
            <div class="card-body">
                @if($assignment->catatan_teknisi)
                <div class="mb-3">
                    <div class="detail-label">Catatan Teknisi</div>
                    <div class="detail-value">{{ $assignment->catatan_teknisi }}</div>
                </div>
                @endif
                
                @if($assignment->foto_sebelum || $assignment->foto_sesudah)
                <div class="row">
                    @if($assignment->foto_sebelum)
                    <div class="col-md-6">
                        <div class="detail-label">Foto Sebelum Perbaikan</div>
                        <div class="detail-value">
                            <img src="{{ asset('storage/'.$assignment->foto_sebelum) }}" class="foto-laporan" alt="Foto Sebelum">
                        </div>
                    </div>
                    @endif
                    
                    @if($assignment->foto_sesudah)
                    <div class="col-md-6">
                        <div class="detail-label">Foto Sesudah Perbaikan</div>
                        <div class="detail-value">
                            <img src="{{ asset('storage/'.$assignment->foto_sesudah) }}" class="foto-laporan" alt="Foto Sesudah">
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @endif
        @endif
    </div>
</body>
</html>