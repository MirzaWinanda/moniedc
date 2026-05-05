<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MerchantApprovalMail;

class AdminMerchantController extends Controller
{
    public function index()
    {
        $merchants = Merchant::whereIn('status', ['pending', 'rejected'])->orderBy('created_at', 'desc')->get();
        return view('admin.merchants.index', compact('merchants'));
    }

    public function show(Merchant $merchant)
    {
        return view('admin.merchants.show', compact('merchant'));
    }

    public function approve(Merchant $merchant)
    {
        $merchant->status = 'approved';
        $merchant->admin_notes = request('admin_notes', 'Akun merchant telah disetujui');
        $merchant->save();

        // Kirim email notifikasi approval
        try {
            Mail::to($merchant->email)->send(new MerchantApprovalMail($merchant, 'approved', $merchant->admin_notes));
        } catch (\Exception $e) {
            // Log error jika email gagal dikirim
            \Log::error('Failed to send approval email: ' . $e->getMessage());
        }

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant berhasil disetujui! Email notifikasi telah dikirim.');
    }

    public function approved()
    {
        $merchants = Merchant::where('status', 'approved')->orderBy('created_at', 'desc')->get();
        return view('admin.merchants.approved', compact('merchants'));
    }

    public function reject(Request $request, Merchant $merchant)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $merchant->status = 'rejected';
        $merchant->admin_notes = $request->reason;
        $merchant->save();

        // Kirim email notifikasi rejection
        try {
            Mail::to($merchant->email)->send(new MerchantApprovalMail($merchant, 'rejected', $merchant->admin_notes));
        } catch (\Exception $e) {
            // Log error jika email gagal dikirim
            \Log::error('Failed to send rejection email: ' . $e->getMessage());
        }

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant berhasil ditolak! Email notifikasi telah dikirim.');
    }

    public function checkNewMerchants()
    {
        $approvedCount = Merchant::where('status', 'approved')->count();
        $pendingCount = Merchant::where('status', 'pending')->count();
        $newApprovedToday = Merchant::where('status', 'approved')
            ->whereDate('updated_at', today())
            ->count();
        $newPendingToday = Merchant::where('status', 'pending')
            ->whereDate('created_at', today())
            ->count();
        
        return response()->json([
            'approvedCount' => $approvedCount,
            'pendingCount' => $pendingCount,
            'newApprovedToday' => $newApprovedToday,
            'newPendingToday' => $newPendingToday,
            'message' => $newApprovedToday > 0 ? "Ada {$newApprovedToday} merchant baru disetujui hari ini" : 'Tidak ada merchant baru'
        ]);
    }

    public function exportExcel()
    {
        $merchants = Merchant::where('status', 'approved')->orderBy('updated_at', 'desc')->get();
        
        $filename = 'merchant_disetujui_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($merchants) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Toko',
                'Nama Pemilik',
                'Email',
                'No HP',
                'Alamat Toko',
                'ID Mesin',
                'Tanggal Disetujui',
                'Admin Notes'
            ]);
            
            // Data
            foreach ($merchants as $index => $merchant) {
                fputcsv($file, [
                    $index + 1,
                    $merchant->nama_toko,
                    $merchant->nama_pemilik,
                    $merchant->email,
                    $merchant->no_hp,
                    $merchant->alamat_toko,
                    $merchant->id_mesin,
                    $merchant->updated_at->format('d/m/Y H:i'),
                    $merchant->admin_notes ?? '-'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function exportPDF()
    {
        $merchants = Merchant::where('status', 'approved')->orderBy('updated_at', 'desc')->get();
        
        return view('admin.merchants.export-pdf', compact('merchants'));
    }

    public function bulkApprove(Request $request)
    {
        $merchantIds = json_decode($request->merchant_ids);
        
        if (empty($merchantIds)) {
            return redirect()->back()->with('error', 'Tidak ada merchant yang dipilih');
        }

        $merchants = Merchant::whereIn('id', $merchantIds)->get();
        $approvedCount = 0;

        foreach ($merchants as $merchant) {
            if ($merchant->status === 'pending' || $merchant->status === 'rejected') {
                $merchant->status = 'approved';
                $merchant->admin_notes = 'Disetujui secara bulk oleh administrator';
                $merchant->save();

                // Kirim email notifikasi approval
                try {
                    Mail::to($merchant->email)->send(new MerchantApprovalMail($merchant, 'approved', $merchant->admin_notes));
                } catch (\Exception $e) {
                    \Log::error('Failed to send bulk approval email: ' . $e->getMessage());
                }

                $approvedCount++;
            }
        }

        return redirect()->route('admin.merchants.index')->with('success', "{$approvedCount} merchant berhasil disetujui! Email notifikasi telah dikirim.");
    }

    public function bulkReject(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'merchant_ids' => 'required|string',
        ]);

        $merchantIds = json_decode($request->merchant_ids);
        
        if (empty($merchantIds)) {
            return redirect()->back()->with('error', 'Tidak ada merchant yang dipilih');
        }

        $merchants = Merchant::whereIn('id', $merchantIds)->get();
        $rejectedCount = 0;

        foreach ($merchants as $merchant) {
            if ($merchant->status === 'pending' || $merchant->status === 'approved') {
                $merchant->status = 'rejected';
                $merchant->admin_notes = $request->reason;
                $merchant->save();

                // Kirim email notifikasi rejection
                try {
                    Mail::to($merchant->email)->send(new MerchantApprovalMail($merchant, 'rejected', $merchant->admin_notes));
                } catch (\Exception $e) {
                    \Log::error('Failed to send bulk rejection email: ' . $e->getMessage());
                }

                $rejectedCount++;
            }
        }

        return redirect()->route('admin.merchants.index')->with('success', "{$rejectedCount} merchant berhasil ditolak! Email notifikasi telah dikirim.");
    }
};