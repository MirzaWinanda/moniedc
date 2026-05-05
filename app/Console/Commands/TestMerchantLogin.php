<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Merchant;
use Illuminate\Support\Facades\Hash;

class TestMerchantLogin extends Command
{
    protected $signature = 'test:merchant-login';
    protected $description = 'Test merchant login credentials';

    public function handle()
    {
        $merchant = Merchant::where('email', 'merchant@moniedc.com')->first();
        
        if ($merchant) {
            $this->info('Merchant found!');
            $this->info('Email: ' . $merchant->email);
            $this->info('No HP: ' . $merchant->no_hp);
            $this->info('Status: ' . $merchant->status);
            $this->info('Password hash: ' . substr($merchant->password, 0, 30) . '...');
            
            // Test password
            $testPassword = 'merchant123';
            $isMatch = Hash::check($testPassword, $merchant->password);
            
            $this->info('Password "merchant123" check: ' . ($isMatch ? 'MATCH ✓' : 'NOT MATCH ✗'));
        } else {
            $this->error('Merchant not found!');
        }
    }
}
