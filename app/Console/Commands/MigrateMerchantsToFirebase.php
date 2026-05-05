<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Merchant;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\AuthException;

class MigrateMerchantsToFirebase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'merchants:migrate-to-firebase';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing merchants to Firebase Authentication';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration of merchants to Firebase...');
        
        $merchants = Merchant::all();
        $firebaseAuth = app(FirebaseAuth::class);
        
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($merchants as $merchant) {
            try {
                // Cek apakah user sudah ada di Firebase
                try {
                    $firebaseUser = $firebaseAuth->getUserByEmail($merchant->email);
                    $this->warn("User {$merchant->email} already exists in Firebase");
                    continue;
                } catch (AuthException $e) {
                    // User tidak ada, lanjutkan dengan create
                }
                
                // Create user di Firebase
                $firebaseAuth->createUser([
                    'email' => $merchant->email,
                    'password' => 'temporary123', // Password sementara
                    'displayName' => $merchant->nama_pemilik,
                ]);
                
                $this->info("✓ Successfully migrated {$merchant->email}");
                $successCount++;
                
            } catch (AuthException $e) {
                $this->error("✗ Failed to migrate {$merchant->email}: " . $e->getMessage());
                $errorCount++;
            }
        }
        
        $this->info("\nMigration completed!");
        $this->info("Success: {$successCount}");
        $this->info("Errors: {$errorCount}");
        
        if ($errorCount > 0) {
            $this->warn("\nNote: Some merchants failed to migrate. They can still login manually.");
        }
    }
} 