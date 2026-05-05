<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\MerchantRegisterController;
use App\Http\Controllers\Admin\AdminMerchantController;
use Illuminate\Http\Request;
// Storage already imported above
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use App\Models\Technician;
use App\Models\Assignment;

Route::get('/', function () {
    return redirect()->route('merchant.login');
});

Route::get('/merchant/register', function() {
    return view('merchant.auth');
})->name('merchant.register');
Route::post('/merchant/register', [MerchantRegisterController::class, 'register'])->name('merchant.register.submit');
Route::get('/merchant/verify-email', [MerchantRegisterController::class, 'verifyEmail'])->name('merchant.verify.email');
Route::get('/merchant/verify-firebase-email', [MerchantRegisterController::class, 'verifyFirebaseEmail'])->name('merchant.verify.firebase.email');
Route::post('/merchant/resend-verification', [MerchantRegisterController::class, 'resendVerification'])->name('merchant.resend.verification');

Route::get('/merchant/login', function() {
    return view('merchant.auth');
})->name('merchant.login');

use App\Http\Controllers\MerchantLoginController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\MerchantPasswordResetController;
use App\Http\Controllers\FirebaseAuthController;

Route::post('/merchant/login', [MerchantLoginController::class, 'login'])->name('merchant.login.submit');

// Firebase Password Reset Routes (Recommended)
Route::get('/merchant/forgot-password', [FirebaseAuthController::class, 'showForgotPassword'])->name('firebase.forgot.password');
Route::post('/merchant/forgot-password', [FirebaseAuthController::class, 'sendPasswordResetEmail'])->name('firebase.password.email');
Route::get('/merchant/reset-password/{token}', [FirebaseAuthController::class, 'showResetPassword'])->name('firebase.password.reset.form');
Route::post('/merchant/reset-password', [FirebaseAuthController::class, 'resetPassword'])->name('firebase.password.reset');
Route::post('/merchant/verify-reset-code', [FirebaseAuthController::class, 'verifyResetCode'])->name('firebase.verify.code');

// Test Firebase Routes
Route::get('/check-firebase', [App\Http\Controllers\CheckFirebaseController::class, 'checkConfig'])->name('check.firebase');
Route::get('/test-firebase', [App\Http\Controllers\TestFirebaseController::class, 'testConnection'])->name('test.firebase');
Route::get('/test-firebase-reset', [App\Http\Controllers\TestFirebaseController::class, 'testPasswordReset'])->name('test.firebase.reset');

// Check Merchant Firebase Status
Route::get('/check-merchant/{email}', [App\Http\Controllers\CheckMerchantFirebaseController::class, 'checkMerchant'])->name('check.merchant.firebase');
Route::get('/register-merchant-firebase/{email}', [App\Http\Controllers\CheckMerchantFirebaseController::class, 'registerToFirebase'])->name('register.merchant.firebase');

// Legacy Password Reset Routes (Backup)
Route::get('/merchant/legacy-forgot-password', [MerchantPasswordResetController::class, 'showForgotPasswordForm'])->name('merchant.forgot.password');
Route::post('/merchant/legacy-forgot-password', [MerchantPasswordResetController::class, 'sendResetLinkEmail'])->name('merchant.password.email');
Route::get('/merchant/legacy-reset-password/{token}', [MerchantPasswordResetController::class, 'showResetForm'])->name('merchant.password.reset.form');
Route::post('/merchant/legacy-reset-password', [MerchantPasswordResetController::class, 'resetPassword'])->name('merchant.password.reset');

Route::get('/merchant/dashboard', function() {
    $merchant = Auth::guard('merchant')->user();
    $totalReports = \App\Models\Report::where('merchant_id', $merchant->id)->count();
    $pendingReports = \App\Models\Report::where('merchant_id', $merchant->id)->where('status', 'pending')->count();
    $completedReports = \App\Models\Report::where('merchant_id', $merchant->id)->where('status', 'selesai')->count();
    $recentReports = \App\Models\Report::where('merchant_id', $merchant->id)->orderByDesc('waktu_lapor')->limit(5)->get();
    return view('merchant.dashboard', compact('merchant', 'totalReports', 'pendingReports', 'completedReports', 'recentReports'));
})->middleware('merchant')->name('merchant.dashboard');

Route::post('/merchant/logout', function() {
    Auth::guard('merchant')->logout();
    return redirect()->route('merchant.login');
})->name('merchant.logout');

Route::get('/merchant/profile', function() {
    $merchant = Auth::guard('merchant')->user();
    return view('merchant.profile', compact('merchant'));
})->middleware('merchant')->name('merchant.profile');

Route::post('/merchant/profile/update', function(Request $request) {
    $merchant = Auth::guard('merchant')->user();
    
    $request->validate([
        'foto' => 'required|image|max:2048',
    ]);
    
    if ($request->hasFile('foto')) {
        // Delete old photo if exists
        if ($merchant->foto) {
            Storage::disk('public')->delete($merchant->foto);
        }
        
        // Store new photo
        $fotoPath = $request->file('foto')->store('merchants', 'public');
        
        $merchant->update([
            'foto' => $fotoPath
        ]);
        
        return redirect()->back()->with('success', 'Foto profile berhasil diperbarui!');
    }
    
    return redirect()->back()->with('error', 'Gagal memperbarui foto profile.');
})->middleware('merchant')->name('merchant.profile.update');

Route::get('/merchant/report/create', function() {
    $merchant = Auth::guard('merchant')->user();
    return view('merchant.report_create', compact('merchant'));
})->middleware('merchant')->name('merchant.report.create');

Route::post('/merchant/report/store', function(Request $request) {
    $merchant = Auth::guard('merchant')->user();
    $request->validate([
        'deskripsi' => 'required|string',
                'foto' => 'required|image|max:2048',
    ]);
    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('reports', 'public');
    }
    
    $report = \App\Models\Report::create([
        'merchant_id' => $merchant->id,
        'deskripsi' => $request->deskripsi,
        'foto' => $fotoPath,
        'status' => 'pending',
        'waktu_lapor' => now(),
    ]);

    // Kirim notifikasi ke semua admin
    $admins = \App\Models\Admin::all();
    foreach ($admins as $admin) {
        $admin->notify(new \App\Notifications\NewReportNotification($report));
    }

    return redirect()->route('merchant.dashboard')->with('success', 'Laporan berhasil dikirim!');
})->middleware('merchant')->name('merchant.report.store');

Route::get('/merchant/reports/history', function() {
    $merchant = Auth::guard('merchant')->user();
    $reports = \App\Models\Report::where('merchant_id', $merchant->id)->orderByDesc('waktu_lapor')->get();
    return view('merchant.report_history', compact('merchant', 'reports'));
})->middleware('merchant')->name('merchant.report.history');

Route::get('/merchant/reports/{id}', function($id) {
    $merchant = Auth::guard('merchant')->user();
    $report = \App\Models\Report::where('merchant_id', $merchant->id)->findOrFail($id);
    return view('merchant.report_detail', compact('merchant', 'report'));
})->middleware('merchant')->name('merchant.showReport');

// Login Admin
Route::get('/admin/login', function() {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function(Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    $credentials = $request->only('email', 'password');
    if (Auth::guard('admin')->attempt($credentials)) {
        return redirect()->route('admin.dashboard');
    }
    return back()->withErrors(['email' => 'Email atau password salah'])->withInput();
})->name('admin.login.submit');

// Dashboard Admin
Route::get('/admin/dashboard', function() {
    $admin = Auth::guard('admin')->user();
    $totalReports = \App\Models\Report::count();
    $statusBaru = \App\Models\Report::where('status', 'pending')->count();
    $statusProses = \App\Models\Report::where('status', 'dalam_penanganan')->count();
    $statusSelesai = \App\Models\Report::where('status', 'selesai')->count();
    $approvedMerchants = \App\Models\Merchant::where('status', 'approved')->count();
    $pendingMerchants = \App\Models\Merchant::where('status', 'pending')->count();

    // Chart data: last 14 days reports count
    $daysRange = collect(range(13, 0))->map(function ($i) {
        return now()->subDays($i);
    });
    $chartLabels = $daysRange->map(function ($date) { return $date->format('d M'); });
    $reportsDaily = $daysRange->map(function ($date) {
        return \App\Models\Report::whereDate('waktu_lapor', $date->toDateString())->count();
    });

    // Chart data: status distribution
    $statusDistribution = [
        'pending' => $statusBaru,
        'dalam_penanganan' => $statusProses,
        'selesai' => $statusSelesai,
    ];

    // Chart data: monthly reports by status (current year)
    $currentYear = now()->year;
    $monthlyCompleted = [];
    $monthlyPending = [];
    $monthlyProses = [];
    for ($m = 1; $m <= 12; $m++) {
        $monthlyCompleted[] = \App\Models\Report::where('status', 'selesai')
            ->whereYear('waktu_lapor', $currentYear)
            ->whereMonth('waktu_lapor', $m)
            ->count();
        $monthlyPending[] = \App\Models\Report::where('status', 'pending')
            ->whereYear('waktu_lapor', $currentYear)
            ->whereMonth('waktu_lapor', $m)
            ->count();
        $monthlyProses[] = \App\Models\Report::where('status', 'dalam_penanganan')
            ->whereYear('waktu_lapor', $currentYear)
            ->whereMonth('waktu_lapor', $m)
            ->count();
    }

    return view('admin.dashboard', [
        'admin' => $admin,
        'totalReports' => $totalReports,
        'statusBaru' => $statusBaru,
        'statusProses' => $statusProses,
        'statusSelesai' => $statusSelesai,
        'approvedMerchants' => $approvedMerchants,
        'pendingMerchants' => $pendingMerchants,
        'chartLabels' => $chartLabels,
        'reportsDaily' => $reportsDaily,
        'statusDistribution' => $statusDistribution,
        'monthlyCompleted' => $monthlyCompleted,
        'monthlyPending' => $monthlyPending,
        'monthlyProses' => $monthlyProses,
        'currentYear' => $currentYear,
        'merchantsSummary' => [
            'approved' => $approvedMerchants,
            'pending' => $pendingMerchants,
        ],
    ]);
})->middleware('admin')->name('admin.dashboard');

Route::get('/admin/logout', function() {
    Auth::guard('admin')->logout();
    return redirect()->route('admin.login');
})->name('admin.logout');

// Merchant Approval Routes for Admin
Route::get('/admin/merchants', [AdminMerchantController::class, 'index'])->middleware('admin')->name('admin.merchants.index');
Route::get('/admin/merchants/approved', [AdminMerchantController::class, 'approved'])->middleware('admin')->name('admin.merchants.approved');
Route::get('/admin/merchants/export/excel', [AdminMerchantController::class, 'exportExcel'])->middleware('admin')->name('admin.merchants.export.excel');
Route::get('/admin/merchants/export/pdf', [AdminMerchantController::class, 'exportPDF'])->middleware('admin')->name('admin.merchants.export.pdf');
Route::post('/admin/merchants/bulk/approve', [AdminMerchantController::class, 'bulkApprove'])->middleware('admin')->name('admin.merchants.bulk.approve');
Route::post('/admin/merchants/bulk/reject', [AdminMerchantController::class, 'bulkReject'])->middleware('admin')->name('admin.merchants.bulk.reject');
Route::get('/admin/check-new-merchants', [AdminMerchantController::class, 'checkNewMerchants'])->middleware('admin')->name('admin.check.new.merchants');
Route::get('/admin/merchants/{merchant}', [AdminMerchantController::class, 'show'])->middleware('admin')->name('admin.merchants.show');
Route::post('/admin/merchants/{merchant}/approve', [AdminMerchantController::class, 'approve'])->middleware('admin')->name('admin.merchants.approve');
Route::post('/admin/merchants/{merchant}/reject', [AdminMerchantController::class, 'reject'])->middleware('admin')->name('admin.merchants.reject');


// Daftar Laporan Masuk untuk Admin
Route::get('/admin/laporan', function(Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    $status = $request->query('status');
    $query = \App\Models\Report::orderByDesc('waktu_lapor');
    if ($status && in_array($status, ['pending','dalam_penanganan','selesai'])) {
        $query->where('status', $status);
    }
    $reports = $query->get();
    return view('admin.laporan', compact('reports', 'status', 'admin'));
})->middleware('admin')->name('admin.laporan');

Route::get('/admin/notifications/mark-all-as-read', function() {
    $admin = Auth::guard('admin')->user();
    $admin->unreadNotifications->markAsRead();
    return back();
})->middleware('admin')->name('admin.notifications.markAllAsRead');

Route::get('/admin/notifications/{id}/mark-as-read', function($id) {
    $admin = Auth::guard('admin')->user();
    $notification = $admin->notifications()->where('id', $id)->first();
    if ($notification) {
        $notification->markAsRead();
    }
    return back();
})->middleware('admin')->name('admin.notifications.markAsRead');

Route::get('/admin/notifications/fetch', [AdminNotificationController::class, 'checkNewNotifications'])->middleware('admin')->name('admin.notifications.fetch');

Route::get('/admin/laporan/{id}', function(Illuminate\Http\Request $request, $id) {
    $admin = Auth::guard('admin')->user();
    $report = \App\Models\Report::with(['merchant', 'assignment.technician'])->findOrFail($id);

    // Tandai notifikasi terkait sebagai sudah dibaca jika ada
    if ($request->has('notification_id')) {
        $notification = $admin->notifications()->where('id', $request->query('notification_id'))->first();
        if ($notification) {
            $notification->markAsRead();
        }
    }

    // Ambil teknisi yang sedang tidak bertugas (tidak ada assignment status aktif)
    $busyTechIds = Assignment::where('status', 'aktif')->pluck('technician_id');
    $teknisis = \App\Models\Technician::whereNotIn('id', $busyTechIds)->orderBy('nama')->get();
    return view('admin.detail_laporan', compact('admin', 'report', 'teknisis'));
})->middleware('admin')->name('admin.laporan.detail');

Route::post('/admin/laporan/{id}/tugaskan', function(Illuminate\Http\Request $request, $id) {
    $request->validate([
        'technician_id' => 'required|exists:technicians,id',
        'jadwal_kunjungan' => 'required|date',
    ]);
    // Cek apakah teknisi sedang bertugas
    $busy = \App\Models\Assignment::where('technician_id', $request->technician_id)
        ->where('status', 'aktif')->exists();
    if ($busy) {
        return redirect()->route('admin.laporan.detail', $id)->with('error', 'Teknisi sedang bertugas di tempat lain!');
    }
    // Simpan assignment
    $assignment = \App\Models\Assignment::create([
        'report_id' => $id,
        'technician_id' => $request->technician_id,
        'jadwal_kunjungan' => $request->jadwal_kunjungan,
        'status' => 'aktif',
        'admin_id' => Auth::guard('admin')->id(),
    ]);
    // Update status laporan
    $report = \App\Models\Report::findOrFail($id);
    $report->status = 'dalam_penanganan';
    $report->save();
    
    // Kirim notifikasi ke teknisi
    $technician = \App\Models\Technician::findOrFail($request->technician_id);
    $technician->notify(new \App\Notifications\AssignmentNotification($assignment));
    
    return redirect()->route('admin.laporan.detail', $id)->with('success', 'Teknisi berhasil ditugaskan!');
})->middleware('admin')->name('admin.tugaskan');

Route::get('/admin/teknisi', function() {
    $admin = Auth::guard('admin')->user();
    $teknisis = Technician::orderBy('nama')->get();
    return view('admin.teknisi', compact('admin', 'teknisis'));
})->middleware('admin')->name('admin.teknisi');

Route::post('/admin/teknisi/tambah', function(Illuminate\Http\Request $request) {
    $request->validate([
        'nama' => 'required|string|max:100',
        'email' => 'required|email|unique:technicians,email',
        'no_hp' => 'required|string|max:20',
        'password' => 'required|string|min:6',
        'foto' => 'nullable|image|max:2048',
    ]);
    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('teknisi', 'public');
    }
    try {
        Technician::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'password_plain' => $request->password, // Simpan password plain text untuk admin
            'foto' => $fotoPath,
        ]);
        return redirect()->route('admin.teknisi')->with('success', 'Teknisi berhasil ditambahkan!');
    } catch (\Exception $e) {
        return redirect()->route('admin.teknisi')->with('error', 'Gagal menambah teknisi: ' . $e->getMessage());
    }
})->middleware('admin')->name('admin.teknisi.tambah');

// Edit teknisi (nama, email, no_hp, foto)
Route::post('/admin/teknisi/{id}/edit', function($id, Illuminate\Http\Request $request) {
    $request->validate([
        'nama' => 'required|string|max:100',
        'email' => 'required|email|unique:technicians,email,' . $id,
        'no_hp' => 'required|string|max:20',
        'foto' => 'nullable|image|max:2048',
    ]);

    try {
        $teknisi = \App\Models\Technician::findOrFail($id);

        $teknisi->nama = $request->nama;
        $teknisi->email = $request->email;
        $teknisi->no_hp = $request->no_hp;

        if ($request->hasFile('foto')) {
            if ($teknisi->foto && Storage::disk('public')->exists($teknisi->foto)) {
                Storage::disk('public')->delete($teknisi->foto);
            }
            $teknisi->foto = $request->file('foto')->store('teknisi', 'public');
        }

        $teknisi->save();

        return response()->json(['success' => true, 'message' => 'Data teknisi berhasil diperbarui']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Gagal memperbarui data: '.$e->getMessage()]);
    }
})->middleware('admin')->name('admin.teknisi.edit');

// Delete teknisi route
Route::delete('/admin/teknisi/{id}/hapus', function($id) {
    try {
        $teknisi = \App\Models\Technician::findOrFail($id);
        
        // Cek apakah teknisi sedang bertugas
        $activeAssignment = \App\Models\Assignment::where('technician_id', $id)
            ->where('status', 'aktif')
            ->first();
            
        if ($activeAssignment) {
            return response()->json([
                'success' => false,
                'message' => 'Teknisi sedang bertugas dan tidak bisa dihapus'
            ]);
        }
        
        // Hapus teknisi
        $teknisi->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Teknisi berhasil dihapus'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus teknisi: ' . $e->getMessage()
        ]);
    }
})->middleware('admin')->name('admin.teknisi.hapus');

// Reset password teknisi route
Route::post('/admin/teknisi/{id}/reset-password', function($id, Illuminate\Http\Request $request) {
    try {
        $teknisi = \App\Models\Technician::findOrFail($id);
        $newPassword = $request->input('password', 'password123');
        
        // Update password (hashed dan plain)
        $teknisi->password = Hash::make($newPassword);
        $teknisi->password_plain = $newPassword;
        $teknisi->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Password berhasil direset'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal reset password: ' . $e->getMessage()
        ]);
    }
})->middleware('admin')->name('admin.teknisi.reset-password');

Route::get('/admin/penugasan', function() {
    $admin = Auth::guard('admin')->user();
    $assignments = \App\Models\Assignment::with(['technician', 'report.merchant'])
        ->where('status', 'aktif')
        ->orderByDesc('jadwal_kunjungan')
        ->get();
    return view('admin.penugasan', compact('admin', 'assignments'));
})->middleware('admin')->name('admin.penugasan');

Route::post('/admin/penugasan/{assignment}/selesai', function($assignment) {
    $assignment = \App\Models\Assignment::findOrFail($assignment);
    $assignment->status = 'selesai';
    $assignment->save();
    // Update status laporan
    $report = \App\Models\Report::findOrFail($assignment->report_id);
    $report->status = 'selesai';
    $report->save();
    return redirect()->route('admin.laporan.detail', $report->id)->with('success', 'Penugasan dan laporan ditandai selesai!');
})->middleware('admin')->name('admin.penugasan.selesai');

Route::get('/admin/riwayat', function(Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    $query = \App\Models\Report::with(['merchant', 'assignment.technician']);
    if ($request->status && in_array($request->status, ['pending','dalam_penanganan','selesai'])) {
        $query->where('status', $request->status);
    }
    if ($request->tanggal) {
        $query->whereDate('waktu_lapor', $request->tanggal);
    }
    if ($request->lokasi) {
        $query->whereHas('merchant', function($q) use ($request) {
            $q->where('nama_toko', 'like', '%'.$request->lokasi.'%');
        });
    }
    $reports = $query->orderByDesc('waktu_lapor')->get();
    return view('admin.riwayat_laporan', compact('admin', 'reports'));
})->middleware('admin')->name('admin.riwayat');

// Export Routes for Reports
Route::get('/admin/reports/export/pdf', function(Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    $query = \App\Models\Report::with(['merchant', 'assignment.technician'])->orderByDesc('waktu_lapor');
    
    // Apply filters
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    if ($request->filled('tanggal')) {
        $query->whereDate('waktu_lapor', $request->tanggal);
    }
    if ($request->filled('lokasi')) {
        $query->whereHas('merchant', function($q) use ($request) {
            $q->where('nama_toko', 'like', '%' . $request->lokasi . '%');
        });
    }
    
    $reports = $query->get();
    return view('admin.reports.export-pdf', compact('reports', 'admin'));
})->middleware('admin')->name('admin.reports.export.pdf');

Route::get('/admin/reports/export/monthly', function(Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    $month = $request->get('month', now()->month);
    $year = $request->get('year', now()->year);
    
    $query = \App\Models\Report::with(['merchant', 'assignment.technician'])
        ->whereYear('waktu_lapor', $year)
        ->whereMonth('waktu_lapor', $month)
        ->orderByDesc('waktu_lapor');
    
    // Apply additional filters
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    if ($request->filled('lokasi')) {
        $query->whereHas('merchant', function($q) use ($request) {
            $q->where('nama_toko', 'like', '%' . $request->lokasi . '%');
        });
    }
    
    $reports = $query->get();
    $monthName = \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');
    
    return view('admin.reports.export-monthly', compact('reports', 'admin', 'monthName', 'month', 'year'));
})->middleware('admin')->name('admin.reports.export.monthly');

Route::get('/admin/reports/export/excel', function(Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    $query = \App\Models\Report::with(['merchant', 'assignment.technician'])->orderByDesc('waktu_lapor');
    
    // Apply filters
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    if ($request->filled('tanggal')) {
        $query->whereDate('waktu_lapor', $request->tanggal);
    }
    if ($request->filled('lokasi')) {
        $query->whereHas('merchant', function($q) use ($request) {
            $q->where('nama_toko', 'like', '%' . $request->lokasi . '%');
        });
    }
    
    $reports = $query->get();
    
    $filename = 'riwayat_laporan_' . date('Y-m-d_H-i-s') . '.csv';
    
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ];
    
    $callback = function() use ($reports) {
        $file = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fwrite($file, "\xEF\xBB\xBF");
        
        // Header
        fputcsv($file, [
            'No',
            'Merchant',
            'Deskripsi',
            'Status',
            'Waktu Lapor',
            'Teknisi',
            'Alamat Toko'
        ]);
        
        // Data
        foreach ($reports as $index => $report) {
            fputcsv($file, [
                $index + 1,
                $report->merchant->nama_toko ?? '-',
                $report->deskripsi,
                $report->status,
                \Carbon\Carbon::parse($report->waktu_lapor)->format('d/m/Y H:i'),
                $report->assignment->technician->nama ?? '-',
                $report->merchant->alamat_toko ?? '-'
            ]);
        }
        
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
})->middleware('admin')->name('admin.reports.export.excel');

Route::get('/admin/profile', function() {
    $admin = Auth::guard('admin')->user();
    return view('admin.profile', compact('admin'));
})->middleware('admin')->name('admin.profile');

Route::post('/admin/profile', function(Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    $request->validate([
        'nama' => 'required|string|max:100',
        'foto' => 'nullable|image|max:2048',
    ]);
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('admin', 'public');
        $admin->foto = $fotoPath;
    }
    $admin->nama = $request->nama;
    $admin->save();
    return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui!');
})->middleware('admin')->name('admin.profile.update');

Route::get('/teknisi/login', function() {
    return view('teknisi.login');
})->name('teknisi.login');

Route::post('/teknisi/login', function(Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    
    $credentials = $request->only('email', 'password');
    if (Auth::guard('teknisi')->attempt($credentials)) {
        return redirect()->route('teknisi.dashboard');
    }
    return back()->with('error', 'Email atau password salah')->withInput();
})->name('teknisi.login.submit');

Route::get('/teknisi/dashboard', function() {
    $teknisi = Auth::guard('teknisi')->user();
    $assignments = \App\Models\Assignment::with(['report.merchant'])
        ->where('technician_id', $teknisi->id)
        ->where('status', 'aktif')
        ->orderByDesc('jadwal_kunjungan')
        ->get();
    return view('teknisi.dashboard', compact('teknisi', 'assignments'));
})->middleware('teknisi')->name('teknisi.dashboard');

Route::get('/teknisi/logout', function() {
    Auth::guard('teknisi')->logout();
    return redirect()->route('teknisi.login');
})->name('teknisi.logout');

// Firebase Password Reset Routes for Technicians
Route::get('/teknisi/forgot-password', [App\Http\Controllers\FirebaseAuthController::class, 'showForgotPasswordTechnician'])->name('teknisi.firebase.forgot.password');
Route::post('/teknisi/forgot-password', [App\Http\Controllers\FirebaseAuthController::class, 'sendPasswordResetEmailTechnician'])->name('teknisi.firebase.password.email');
Route::get('/teknisi/reset-password/{token}', [App\Http\Controllers\FirebaseAuthController::class, 'showResetPasswordTechnician'])->name('teknisi.firebase.password.reset.form');
Route::post('/teknisi/reset-password', [App\Http\Controllers\FirebaseAuthController::class, 'resetPasswordTechnician'])->name('teknisi.firebase.password.reset');

Route::get('/teknisi/profile', function() {
    $teknisi = Auth::guard('teknisi')->user();
    return view('teknisi.profile', compact('teknisi'));
})->middleware('teknisi')->name('teknisi.profile');

Route::post('/teknisi/profile/update', function(Request $request) {
    $teknisi = Auth::guard('teknisi')->user();
    
    $request->validate([
        'nama' => 'required|string|max:100',
        'no_hp' => 'required|string|max:20',
        'foto' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        if ($teknisi->foto) {
            Storage::disk('public')->delete($teknisi->foto);
        }
        $fotoPath = $request->file('foto')->store('teknisi', 'public');
        $teknisi->foto = $fotoPath;
    }
    
    $teknisi->nama = $request->nama;
    $teknisi->no_hp = $request->no_hp;
    $teknisi->save();
    
    return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
})->middleware('teknisi')->name('teknisi.profile.update');

Route::post('/teknisi/profile/update-password', function(Request $request) {
    $teknisi = Auth::guard('teknisi')->user();

    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|string|min:6|confirmed',
    ]);

    if (!Hash::check($request->current_password, $teknisi->password)) {
        return back()->withErrors(['current_password' => 'Password saat ini salah.']);
    }

    $teknisi->password = Hash::make($request->new_password);
    $teknisi->password_plain = $request->new_password; // Update plain password for consistency
    $teknisi->save();

    return redirect()->back()->with('success', 'Password berhasil diperbarui!');
})->middleware('teknisi')->name('teknisi.profile.update.password');

Route::get('/teknisi/tugas/{assignment}', function($assignment) {
    $teknisi = Auth::guard('teknisi')->user();
    $assignment = \App\Models\Assignment::with(['report.merchant'])->findOrFail($assignment);
    if ($assignment->technician_id != $teknisi->id) {
        abort(403);
    }
    $report = $assignment->report;
    return view('teknisi.detail_laporan', compact('assignment', 'report'));
})->middleware('teknisi')->name('teknisi.laporan.detail');

Route::post('/teknisi/tugas/{assignment}/konfirmasi', function($assignment) {
    $teknisi = Auth::guard('teknisi')->user();
    $assignment = \App\Models\Assignment::findOrFail($assignment);
    if ($assignment->technician_id != $teknisi->id) {
        abort(403);
    }
    $assignment->konfirmasi = true;
    $assignment->save();
    return back()->with('success', 'Anda siap menangani tugas ini!');
})->middleware('teknisi')->name('teknisi.konfirmasi');

Route::post('/teknisi/tugas/{assignment}/selesai', function(Request $request, $assignment) {
    $teknisi = Auth::guard('teknisi')->user();
    $assignment = \App\Models\Assignment::findOrFail($assignment);
    
    if ($assignment->technician_id != $teknisi->id) {
        abort(403);
    }

    $request->validate([
        'foto_sebelum' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'foto_sesudah' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'catatan_teknisi' => 'required|string|min:10'
    ]);

    // Upload foto
    $fotoSebelumPath = null;
    if ($request->hasFile('foto_sebelum')) {
        $fotoSebelumPath = $request->file('foto_sebelum')->store('assignments/before', 'public');
    }
    
    $fotoSesudahPath = $request->file('foto_sesudah')->store('assignments/after', 'public');

    // Update assignment dengan dokumentasi
    $assignment->update([
        'foto_sebelum' => $fotoSebelumPath,
        'foto_sesudah' => $fotoSesudahPath,
        'catatan_teknisi' => $request->catatan_teknisi,
        'waktu_selesai' => now(),
        'status' => 'selesai'
    ]);

    // Update status laporan
    $report = $assignment->report;
    $report->status = 'selesai';
    $report->save();

    // Kirim notifikasi ke admin
    $admin = $assignment->admin;
    if ($admin) {
        $admin->notify(new \App\Notifications\CompletionNotification($assignment, 'admin'));
    }

    // Kirim notifikasi ke merchant
    $merchant = $assignment->report->merchant;
    $merchant->notify(new \App\Notifications\CompletionNotification($assignment, 'merchant'));

    return redirect()->route('teknisi.dashboard')->with('success', 'Tugas berhasil diselesaikan! Dokumentasi telah dikirim.');
})->middleware('teknisi')->name('teknisi.selesai');

Route::post('/teknisi/tugas/{assignment}/tindakan', function(Illuminate\Http\Request $request, $assignment) {
    $teknisi = Auth::guard('teknisi')->user();
    $assignment = \App\Models\Assignment::findOrFail($assignment);
    if ($assignment->technician_id != $teknisi->id) {
        abort(403);
    }
    $request->validate([
        'deskripsi_tindakan' => 'required',
        'status_mesin' => 'required',
        'dokumentasi' => 'nullable|image|max:2048',
    ]);
    $assignment->deskripsi_tindakan = $request->deskripsi_tindakan;
    $assignment->status_mesin = $request->status_mesin;
    $assignment->komentar = $request->komentar;
    if ($request->hasFile('dokumentasi')) {
        $assignment->dokumentasi = $request->file('dokumentasi')->store('dokumentasi', 'public');
    }
    $assignment->status = 'selesai';
    $assignment->save();
    // Update status laporan
    $report = $assignment->report;
    $report->status = 'selesai';
    $report->save();
    return back()->with('success', 'Tindakan berhasil disimpan & tugas selesai!');
})->middleware('teknisi')->name('teknisi.tindakan');

// Merchant Notification Routes
Route::get('/merchant/notifications/mark-all-as-read', function() {
    $merchant = Auth::guard('merchant')->user();
    $merchant->unreadNotifications->markAsRead();
    return back();
})->middleware('merchant')->name('merchant.notifications.markAllAsRead');

Route::get('/merchant/notifications/{id}/mark-as-read', function($id) {
    $merchant = Auth::guard('merchant')->user();
    $notification = $merchant->notifications()->where('id', $id)->first();
    if ($notification) {
        $notification->markAsRead();
    }
    return back();
})->middleware('merchant')->name('merchant.notifications.markAsRead');

// Teknisi Notification Routes
Route::get('/teknisi/notifications/mark-all-as-read', function() {
    $teknisi = Auth::guard('teknisi')->user();
    $teknisi->unreadNotifications->markAsRead();
    return back();
})->middleware('teknisi')->name('teknisi.notifications.markAllAsRead');

Route::get('/teknisi/notifications/{id}/mark-as-read', function($id) {
    $teknisi = Auth::guard('teknisi')->user();
    $notification = $teknisi->notifications()->where('id', $id)->first();
    if ($notification) {
        $notification->markAsRead();
    }
    return back();
})->middleware('teknisi')->name('teknisi.notifications.markAsRead');

// Test Email Notification Routes
Route::get('/test-email-approval/{merchant}', function($merchant) {
    $merchant = \App\Models\Merchant::findOrFail($merchant);
    try {
        \Illuminate\Support\Facades\Mail::to($merchant->email)->send(new \App\Mail\MerchantApprovalMail($merchant, 'approved', 'Test approval email'));
        return response()->json(['success' => true, 'message' => 'Approval email sent successfully!']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Failed to send email: ' . $e->getMessage()]);
    }
})->name('test.email.approval');

Route::get('/test-email-rejection/{merchant}', function($merchant) {
    $merchant = \App\Models\Merchant::findOrFail($merchant);
    try {
        \Illuminate\Support\Facades\Mail::to($merchant->email)->send(new \App\Mail\MerchantApprovalMail($merchant, 'rejected', 'Test rejection email'));
        return response()->json(['success' => true, 'message' => 'Rejection email sent successfully!']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Failed to send email: ' . $e->getMessage()]);
    }
})->name('test.email.rejection');

// Admin Audio Notification Routes

// Email testing routes
Route::get('/test-email', [App\Http\Controllers\TestEmailController::class, 'testEmail'])->name('test.email');
Route::get('/test-mail-config', [App\Http\Controllers\TestEmailController::class, 'testMailConfig'])->name('test.mail.config');
Route::get('/view-email-logs', [App\Http\Controllers\TestEmailController::class, 'viewEmailLogs'])->name('view.email.logs');
Route::get('/email-setup-guide', [App\Http\Controllers\TestEmailController::class, 'getEmailSetupGuide'])->name('email.setup.guide');
Route::get('/admin/email-logs', function() {
    return view('admin.email-logs');
})->middleware('admin')->name('admin.email.logs');
Route::get('/admin/email-logs-view', function() {
    return view('admin.email-logs-view');
})->middleware('admin')->name('admin.email.logs.view');
Route::get('/admin/stored-emails', [App\Http\Controllers\EmailViewController::class, 'viewStoredEmails'])->middleware('admin')->name('admin.stored.emails');
Route::post('/admin/resend-email', [App\Http\Controllers\EmailViewController::class, 'resendEmail'])->middleware('admin')->name('admin.resend.email');
Route::get('/admin/email-troubleshooting', function() {
    return view('admin.email-troubleshooting');
})->middleware('admin')->name('admin.email.troubleshooting');
