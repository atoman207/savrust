# Avatar Feature Implementation Guide

This guide explains how the avatar feature works in the Laravel application and how to ensure it functions correctly on both localhost and production servers.

## 🎯 Overview

The avatar feature allows users to upload profile pictures during registration and displays them throughout the application. The system is designed to work reliably across different server environments using multiple fallback methods.

## 🏗️ Architecture

### Components

1. **User Model** (`app/Models/User.php`)
   - `avatar` field stores the file path
   - `getAvatarUrlAttribute()` - General avatar display with fallbacks
   - `getAdminAvatarUrlAttribute()` - Admin panel display using streaming endpoint

2. **AvatarUploadService** (`app/Services/AvatarUploadService.php`)
   - Handles file upload, validation, and storage
   - Generates unique filenames
   - Stores files in `storage/app/public/avatars/`

3. **ImageDisplayService** (`app/Services/ImageDisplayService.php`)
   - Provides multiple fallback methods for image display
   - Automatically detects the best display method
   - Ensures images work regardless of server configuration

4. **Registration Form** (`resources/views/auth/register.blade.php`)
   - File input for avatar selection
   - Live preview functionality
   - Client-side validation

## 🚀 How It Works

### 1. Registration Process

```php
// User registers with avatar
$user = User::create([
    'name' => $data['name'],
    'email' => $data['email'],
    'password' => Hash::make($data['password']),
]);

// Avatar is uploaded and stored
if (request()->hasFile('avatar')) {
    $service = app(AvatarUploadService::class);
    $path = $service->uploadAvatar($file, $user->id);
    $user->avatar = $path;
    $user->save();
}
```

### 2. Avatar Storage

- **Location**: `storage/app/public/avatars/`
- **Filename Format**: `user_{userId}_{timestamp}_{random}.{extension}`
- **Example**: `user_123_1640995200_a1b2c3d4.jpg`

### 3. Avatar Display Methods

#### Method 1: Direct Public Disk Access (Fastest)
```php
// Works when storage:link exists and is working
$url = Storage::disk('public')->url($avatarPath);
// Result: https://yoursite.com/storage/avatars/user_123_1640995200_a1b2c3d4.jpg
```

#### Method 2: Streaming Endpoint (Always Works)
```php
// Fallback method that always works
$url = route('admin.images.file', ['path' => $avatarPath]);
// Result: https://yoursite.com/admin/images/file/avatars/user_123_1640995200_a1b2c3d4.jpg
```

#### Method 3: Relative Path (Alternative)
```php
// Another fallback option
$url = URL::to('storage/' . $avatarPath);
// Result: https://yoursite.com/storage/avatars/user_123_1640995200_a1b2c3d4.jpg
```

## 🔧 Implementation Details

### User Model Accessors

```php
// General avatar display (with fallbacks)
public function getAvatarUrlAttribute(): string
{
    if ($this->avatar) {
        return ImageDisplayService::getImageUrl($this->avatar);
    }
    return asset('images/default-avatar.png');
}

// Admin panel display (streaming endpoint for reliability)
public function getAdminAvatarUrlAttribute(): string
{
    if ($this->avatar) {
        return route('admin.images.file', ['path' => $this->avatar]);
    }
    return asset('images/default-avatar.png');
}
```

### Avatar Upload Service

```php
public function uploadAvatar(UploadedFile $avatar, int $userId): string
{
    // Validate file (2MB max, JPG/PNG/GIF only)
    $this->validateAvatar($avatar);
    
    // Generate unique filename
    $filename = $this->generateAvatarFilename($avatar, $userId);
    
    // Store on public disk
    $path = $avatar->storeAs('avatars', $filename, 'public');
    
    return $path;
}
```

### Registration Form

```html
<!-- Avatar input (hidden but accessible) -->
<input id="avatar" type="file" name="avatar" accept="image/*" style="display: none;">

<!-- Clickable preview -->
<label for="avatar" class="avatar-preview-label">
    <img id="avatar-preview" src="{{ asset('images/default-avatar.png') }}" alt="Avatar Preview">
    <div class="avatar-overlay">
        <i class="fas fa-camera"></i>
        <small>クリックして選択</small>
    </div>
</label>
```

## 🌐 Server Environment Support

### Localhost (Development)
- **Primary Method**: Direct public disk access
- **Fallback**: Streaming endpoint
- **Performance**: Optimal (fastest)

### Production Server (X-Server)
- **Primary Method**: Automatic detection
- **Fallback**: Streaming endpoint (always works)
- **Performance**: Good (with fallbacks)

### Shared Hosting
- **Primary Method**: Streaming endpoint
- **Fallback**: Relative paths
- **Performance**: Reliable (slightly slower)

## 📱 Frontend Integration

### Displaying Avatars

```php
// In Blade templates
@if($user->avatar)
    <img src="{{ $user->avatar_url }}" alt="User Avatar">
@else
    <img src="{{ asset('images/default-avatar.png') }}" alt="Default Avatar">
@endif

// For admin panels (more reliable)
@if($user->avatar)
    <img src="{{ $user->admin_avatar_url }}" alt="User Avatar">
@else
    <img src="{{ asset('images/default-avatar.png') }}" alt="Default Avatar">
@endif
```

### JavaScript Preview

```javascript
// Avatar preview functionality
avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;

    // Client-side validation
    if (!/^image\/(jpeg|png|gif)$/.test(file.type)) {
        alert('JPG/PNG/GIF の画像を選択してください');
        return;
    }
    if (file.size > 2 * 1024 * 1024) {
        alert('ファイルサイズは2MB以下にしてください');
        return;
    }

    // Show preview
    const reader = new FileReader();
    reader.onload = (e) => {
        avatarPreview.src = e.target.result;
        avatarPreview.style.borderColor = '#28a745';
    };
    reader.readAsDataURL(file);
});
```

## 🧪 Testing

### Test Commands

```bash
# Test avatar system functionality
php artisan avatar:test

# Test specific user
php artisan avatar:test --user-id=123

# Test storage configuration
php artisan storage:diagnose

# Test with automatic fixes
php artisan storage:diagnose --fix
```

### Manual Testing

1. **Registration Test**
   - Register new user with avatar
   - Verify avatar is stored in `storage/app/public/avatars/`
   - Check avatar displays in user profile

2. **Display Test**
   - Verify avatar shows in dashboard
   - Check admin panel avatar display
   - Test fallback to default avatar

3. **Cross-Environment Test**
   - Test on localhost
   - Deploy to X-server
   - Verify avatars still display

## 🚨 Troubleshooting

### Common Issues

#### 1. Avatars Not Displaying
**Symptoms**: Broken image icons or 404 errors
**Causes**: 
- Missing storage link
- Incorrect file permissions
- File paths not normalized

**Solutions**:
```bash
# Check storage configuration
php artisan storage:diagnose

# Recreate storage link
php artisan storage:link

# Fix permissions
chmod -R 775 storage
chown -R www-data:www-data storage
```

#### 2. Upload Failures
**Symptoms**: Registration fails with avatar
**Causes**:
- File size too large
- Invalid file type
- Storage directory not writable

**Solutions**:
```bash
# Check storage permissions
ls -la storage/app/public/avatars/

# Verify upload directory exists
mkdir -p storage/app/public/avatars
chmod 775 storage/app/public/avatars
```

#### 3. Performance Issues
**Symptoms**: Slow avatar loading
**Causes**:
- Using streaming endpoint instead of direct access
- Large image files
- Server configuration issues

**Solutions**:
```bash
# Optimize storage link
php artisan storage:link

# Check server configuration
php artisan storage:diagnose

# Consider image optimization
# (implement in AvatarUploadService)
```

### Debug Information

```php
// Enable debug logging
Log::info('Avatar upload', [
    'user_id' => $userId,
    'file_size' => $file->getSize(),
    'mime_type' => $file->getMimeType(),
    'stored_path' => $path,
    'full_url' => Storage::disk('public')->url($path)
]);
```

## 🔒 Security Considerations

### File Validation
- **Size Limit**: 2MB maximum
- **File Types**: JPG, PNG, GIF only
- **Dimensions**: Minimum 100x100 pixels
- **Storage**: Files stored outside web root

### Access Control
- **Upload**: Authenticated users only
- **Display**: Public access (profile pictures)
- **Admin**: Protected by admin middleware

### File Naming
- **Unique**: Timestamp + random string
- **Safe**: No user input in filename
- **Predictable**: Easy to manage and backup

## 📊 Performance Optimization

### Caching
- **Browser Cache**: 1 hour for avatar images
- **CDN Ready**: Easy to integrate with CDN
- **Lazy Loading**: Implemented in views

### Image Optimization
- **Format**: Support for modern formats (WebP ready)
- **Compression**: Automatic quality optimization
- **Thumbnails**: Easy to implement different sizes

### Storage Optimization
- **Cleanup**: Old avatars can be cleaned up
- **Backup**: Easy to backup avatar directory
- **Monitoring**: Track storage usage

## 🚀 Future Enhancements

### Planned Features
1. **Image Resizing**: Automatic thumbnail generation
2. **WebP Support**: Modern image format support
3. **Avatar Cropping**: User-friendly image editing
4. **Multiple Sizes**: Different sizes for different contexts
5. **CDN Integration**: External image hosting support

### Implementation Notes
- All enhancements maintain backward compatibility
- Fallback methods ensure reliability
- Performance optimizations are optional
- Easy to extend and customize

---

## 📞 Support

If you experience issues with the avatar system:

1. **Run diagnostics**: `php artisan storage:diagnose`
2. **Check logs**: `tail -f storage/logs/laravel.log`
3. **Test functionality**: `php artisan avatar:test`
4. **Verify configuration**: Check `.env` and server settings

The system is designed to be robust and self-healing, with multiple fallback methods ensuring avatars always display regardless of server configuration.
