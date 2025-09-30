<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\ImageDisplayService;
use Illuminate\Support\Facades\Storage;

class TestAvatarSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'avatar:test {--user-id= : Test specific user ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test avatar system functionality and display methods';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🧪 Testing Avatar System...');
        $this->newLine();

        // Test storage configuration
        $this->testStorageConfiguration();

        // Test user avatars
        $this->testUserAvatars();

        // Test image display service
        $this->testImageDisplayService();

        $this->newLine();
        $this->info('✅ Avatar system test completed!');
        
        return 0;
    }

    private function testStorageConfiguration(): void
    {
        $this->info('📊 Storage Configuration Test:');
        
        $config = ImageDisplayService::checkStorageConfiguration();
        
        $this->line('  Storage Link: ' . ($config['storage_link_exists'] ? '✓ Exists' : '✗ Missing'));
        $this->line('  Public Disk: ' . ($config['public_disk_accessible'] ? '✓ Accessible' : '✗ Not accessible'));
        $this->line('  Link Working: ' . ($config['storage_link_working'] ? '✓ Working' : '⚠ Not working'));
        $this->line('  Recommended: ' . $config['recommended_method']);
        
        $this->newLine();
    }

    private function testUserAvatars(): void
    {
        $this->info('👤 User Avatar Test:');
        
        $userId = $this->option('user-id');
        
        if ($userId) {
            $users = User::where('id', $userId)->get();
        } else {
            $users = User::take(5)->get();
        }

        if ($users->isEmpty()) {
            $this->warn('  No users found to test');
            return;
        }

        foreach ($users as $user) {
            $this->line("  User: {$user->name} (ID: {$user->id})");
            
            if ($user->avatar) {
                $this->line("    Custom Avatar: ✓ {$user->avatar}");
                $this->line("    Avatar URL: {$user->avatar_url}");
                $this->line("    Admin URL: {$user->admin_avatar_url}");
                
                // Check if file exists
                $exists = Storage::disk('public')->exists($user->avatar);
                $this->line("    File Exists: " . ($exists ? '✓ Yes' : '✗ No'));
            } else {
                $this->line("    Custom Avatar: ✗ None (using default)");
                $this->line("    Default URL: {$user->avatar_url}");
            }
            
            $this->line('');
        }
    }

    private function testImageDisplayService(): void
    {
        $this->info('🖼️ Image Display Service Test:');
        
        // Test with a sample path
        $testPath = 'avatars/test.jpg';
        
        $this->line("  Test Path: {$testPath}");
        $this->line("  Image Exists: " . (ImageDisplayService::imageExists($testPath) ? '✓ Yes' : '✗ No'));
        
        try {
            $url = ImageDisplayService::getImageUrl($testPath);
            $this->line("  Generated URL: {$url}");
        } catch (\Exception $e) {
            $this->error("  Error generating URL: " . $e->getMessage());
        }
        
        $this->newLine();
    }
}
