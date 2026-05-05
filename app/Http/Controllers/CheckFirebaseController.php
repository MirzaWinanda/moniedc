<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckFirebaseController extends Controller
{
    public function checkConfig()
    {
        try {
            // Cek apakah file service account ada
            $serviceAccountPath = storage_path('app/firebase/service-account.json');
            
            if (!file_exists($serviceAccountPath)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Service account file not found at: ' . $serviceAccountPath
                ]);
            }
            
            // Baca dan parse file JSON
            $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);
            
            if (!$serviceAccount) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid JSON in service account file'
                ]);
            }
            
            $projectId = $serviceAccount['project_id'] ?? 'not found';
            
            return response()->json([
                'status' => 'success',
                'message' => 'Service account file found',
                'project_id' => $projectId,
                'client_email' => $serviceAccount['client_email'] ?? 'not found',
                'file_path' => $serviceAccountPath
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error reading service account: ' . $e->getMessage()
            ]);
        }
    }
} 