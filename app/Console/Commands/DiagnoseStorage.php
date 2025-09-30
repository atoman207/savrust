<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Services\ImageDisplayService;

class DiagnoseStorage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'storage:diagnose {--fix : Attempt to fix common issues}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Diagnose storage configuration issues and optionally fix them';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Diagnosing storage configuration...');
        $this->newLine();

        // Check storage configuration
        $config = ImageDisplayService::checkStorageConfiguration();
        
        $this->displayStorageStatus($config);
        
        if ($this->option('fix')) {
            $this->attemptFixes($config);
        } else {
            $this->displayRecommendations($config);
        }
        
        return 0;
    }
    
    private function displayStorageStatus(array $config): void
    {
        $this->info('📊 Storage Configuration Status:');
        $this->newLine();
        
        // Storage link status
        $this->line('Storage Link:');
        if ($config['storage_link_exists']) {
            $this->line('  ✓ Exists: ' . public_path('storage'));
        } else {
            $this->line('  ✗ Missing: ' . public_path('storage'));
        }
        
        // Public disk accessibility
        $this->line('Public Disk:');
        if ($config['public_disk_accessible']) {
            $this->line('  ✓ Accessible');
        } else {
            $this->line('  ✗ Not accessible');
        }
        
        // Link functionality
        $this->line('Link Functionality:');
        if ($config['storage_link_working']) {
            $this->line('  ✓ Working properly');
        } else {
            $this->line('  ⚠ Not working properly');
        }
        
        // Recommended method
        $this->line('Recommended Method:');
        if ($config['recommended_method'] === 'public_disk') {
            $this->line('  ✓ Direct public disk access');
        } else {
            $this->line('  ℹ Streaming endpoint (fallback)');
        }
        
        $this->newLine();
    }
    
    private function attemptFixes(array $config): void
    {
        $this->info('🔧 Attempting to fix storage issues...');
        $this->newLine();
        
        $fixed = false;
        
        // Try to create storage link if it doesn't exist
        if (!$config['storage_link_exists']) {
            $this->line('Creating storage link...');
            try {
                $this->call('storage:link');
                $this->info('  ✓ Storage link created successfully');
                $fixed = true;
            } catch (\Exception $e) {
                $this->error('  ✗ Failed to create storage link: ' . $e->getMessage());
            }
        }
        
        // Check permissions
        $this->line('Checking storage permissions...');
        $storagePath = storage_path();
        $publicStoragePath = storage_path('app/public');
        
        if (is_dir($storagePath)) {
            $perms = substr(sprintf('%o', fileperms($storagePath)), -4);
            $this->line("  Storage directory permissions: {$perms}");
            
            if ($perms !== '0755' && $perms !== '0775') {
                $this->warn("  ⚠ Consider setting permissions to 755 or 775");
            }
        }
        
        if (is_dir($publicStoragePath)) {
            $perms = substr(sprintf('%o', fileperms($publicStoragePath)), -4);
            $this->line("  Public storage permissions: {$perms}");
            
            if ($perms !== '0755' && $perms !== '0775') {
                $this->warn("  ⚠ Consider setting permissions to 755 or 775");
            }
        }
        
        // Check if default avatar exists
        $this->line('Checking default avatar...');
        $defaultAvatarPath = 'default-avatar.png';
        if (Storage::disk('public')->exists($defaultAvatarPath)) {
            $this->info('  ✓ Default avatar exists');
        } else {
            $this->warn('  ⚠ Default avatar missing - copying from public/images/');
            try {
                $sourcePath = public_path('images/default-avatar.png');
                if (file_exists($sourcePath)) {
                    Storage::disk('public')->put($defaultAvatarPath, file_get_contents($sourcePath));
                    $this->info('  ✓ Default avatar copied successfully');
                    $fixed = true;
                } else {
                    $this->error('  ✗ Source default avatar not found');
                }
            } catch (\Exception $e) {
                $this->error('  ✗ Failed to copy default avatar: ' . $e->getMessage());
            }
        }
        
        if ($fixed) {
            $this->newLine();
            $this->info('✅ Some issues were fixed. Run this command again to verify.');
        } else {
            $this->newLine();
            $this->info('ℹ No automatic fixes were applied. See recommendations below.');
        }
        
        $this->newLine();
    }
    
    private function displayRecommendations(array $config): void
    {
        $this->info('💡 Recommendations:');
        $this->newLine();
        
        if (!$config['storage_link_exists']) {
            $this->line('1. Create storage link:');
            $this->line('   php artisan storage:link');
            $this->newLine();
        }
        
        if (!$config['storage_link_working']) {
            $this->line('2. Fix storage link issues:');
            $this->line('   - Remove existing link: rm public/storage');
            $this->line('   - Recreate link: php artisan storage:link');
            $this->line('   - Check permissions on storage/app/public directory');
            $this->newLine();
        }
        
        if (!$config['public_disk_accessible']) {
            $this->line('3. Fix public disk access:');
            $this->line('   - Ensure storage/app/public directory exists');
            $this->line('   - Check file permissions (755 or 775)');
            $this->line('   - Verify web server user has read access');
            $this->newLine();
        }
        
        $this->line('4. Server-specific fixes:');
        $this->line('   - On shared hosting: Contact provider about symlink support');
        $this->line('   - On VPS/Dedicated: Ensure proper file ownership');
        $this->line('   - On Windows: Run as Administrator');
        $this->newLine();
        
        $this->line('5. Alternative solutions:');
        $this->line('   - Use streaming endpoint (already implemented)');
        $this->line('   - Configure web server to serve storage directly');
        $this->line('   - Use CDN for image storage');
        $this->newLine();
        
        $this->info('Run with --fix flag to attempt automatic fixes:');
        $this->line('php artisan storage:diagnose --fix');
    }
}
