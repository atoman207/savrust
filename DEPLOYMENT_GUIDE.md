# Deployment Guide for Laravel Image Management System

This guide explains how to deploy the Laravel application to production servers and ensure images display correctly across different environments.

## 🚀 Quick Start

### 1. Server Requirements
- PHP 8.0+ with required extensions
- MySQL/MariaDB 5.7+
- Web server (Apache/Nginx)
- Composer
- Node.js (for asset compilation)

### 2. Deployment Steps

```bash
# Clone or upload your code
git clone <your-repo> /path/to/your/app

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Set up environment
cp .env.example .env
# Edit .env with your production settings

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Create storage link
php artisan storage:link

# Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## 🖼️ Image Display Configuration

### Understanding the System

The application uses a **multi-layered approach** to display images:

1. **Primary Method**: Direct public disk access (fastest, requires `storage:link`)
2. **Fallback Method**: Streaming endpoint (always works, slightly slower)
3. **Automatic Detection**: System chooses the best method automatically

### Storage Link Issues

If images aren't displaying, the most common cause is missing or broken storage links:

```bash
# Check if storage link exists
ls -la public/storage

# Remove broken link (if exists)
rm public/storage

# Create fresh link
php artisan storage:link

# Verify link
ls -la public/storage
```

### Permission Issues

```bash
# Set correct ownership (adjust www-data to your web server user)
sudo chown -R www-data:www-data storage
sudo chown -R www-data:www-data bootstrap/cache

# Set correct permissions
sudo chmod -R 775 storage
sudo chmod -R 775 bootstrap/cache
```

## 🔧 Troubleshooting

### Use the Diagnostic Command

The application includes a diagnostic tool:

```bash
# Check storage configuration
php artisan storage:diagnose

# Attempt automatic fixes
php artisan storage:diagnose --fix
```

### Common Issues and Solutions

#### 1. Images Show as Placeholders
**Cause**: Storage link missing or broken
**Solution**: 
```bash
php artisan storage:link
# Check permissions on storage/app/public
```

#### 2. 404 Errors for Images
**Cause**: Web server not configured for storage access
**Solution**: Ensure `public/storage` symlink exists and points to `storage/app/public`

#### 3. Permission Denied Errors
**Cause**: Incorrect file ownership/permissions
**Solution**:
```bash
sudo chown -R www-data:www-data storage
sudo chmod -R 775 storage
```

#### 4. Images Load Slowly
**Cause**: Using streaming endpoint instead of direct access
**Solution**: Fix storage link and ensure public disk is accessible

### Server-Specific Solutions

#### Shared Hosting
Many shared hosting providers don't support symlinks. Use these alternatives:

1. **Streaming Endpoint** (already implemented)
2. **Direct File Access**: Configure web server to serve `storage/app/public` directly
3. **CDN**: Upload images to external CDN

#### VPS/Dedicated Server
Full control over server configuration:

```bash
# Ensure symlink support
ln -sf storage/app/public public/storage

# Set proper ownership
chown -R www-data:www-data /path/to/your/app
chmod -R 755 /path/to/your/app
chmod -R 775 storage bootstrap/cache
```

#### Windows Server
```cmd
# Run as Administrator
mklink /D public\storage storage\app\public
```

## ⚙️ Environment Configuration

### .env Settings for Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# File Storage
FILESYSTEM_DISK=public

# Image Display (optional)
IMAGE_DISPLAY_METHOD=auto
IMAGE_STREAMING_ENABLED=true
IMAGE_PUBLIC_DISK_ENABLED=true
```

### Web Server Configuration

#### Apache (.htaccess)
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>

# Ensure storage directory is accessible
<Directory "/path/to/your/app/storage/app/public">
    Require all granted
</Directory>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/app/public;
    
    index index.php index.html index.htm;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # Serve storage files directly
    location /storage {
        alias /path/to/your/app/storage/app/public;
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

## 📱 Mobile Optimization

The application automatically detects mobile devices and applies optimizations:

- **Reduced animations** for better performance
- **Touch-friendly interfaces**
- **Optimized image loading**
- **Responsive design**

## 🔒 Security Considerations

### File Upload Security
- Images are validated for type and size
- Files are stored outside web root
- Direct access to storage is restricted

### Access Control
- Admin middleware protects image management
- User authentication required for all operations
- CSRF protection enabled

## 📊 Monitoring and Maintenance

### Regular Checks
```bash
# Check storage configuration
php artisan storage:diagnose

# Monitor storage usage
du -sh storage/app/public

# Check for broken symlinks
find public -type l -exec test ! -e {} \; -print

# Verify permissions
ls -la storage/app/public
```

### Log Monitoring
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check web server logs
tail -f /var/log/nginx/error.log
tail -f /var/log/apache2/error.log
```

## 🚨 Emergency Procedures

### If Images Stop Working Completely

1. **Check storage link**:
   ```bash
   php artisan storage:diagnose
   ```

2. **Recreate storage link**:
   ```bash
   rm public/storage
   php artisan storage:link
   ```

3. **Check file permissions**:
   ```bash
   chmod -R 775 storage
   chown -R www-data:www-data storage
   ```

4. **Verify web server configuration**:
   - Check if `public/storage` is accessible
   - Verify `.htaccess` or nginx config

5. **Fallback to streaming endpoint**:
   - The system automatically uses streaming if direct access fails
   - Images will still display, just slightly slower

## 📞 Support

If you continue to experience issues:

1. Run `php artisan storage:diagnose --fix`
2. Check the Laravel logs in `storage/logs/laravel.log`
3. Verify your web server configuration
4. Contact your hosting provider about symlink support

## 🎯 Performance Tips

### For High-Traffic Sites
- Use CDN for image storage
- Enable image caching headers
- Implement image compression
- Use WebP format when possible

### For Shared Hosting
- Streaming endpoint is your friend
- Consider external image hosting
- Optimize image sizes before upload

---

**Remember**: The application is designed to work even when the storage link is broken. It will automatically fall back to the streaming endpoint, ensuring images always display.
