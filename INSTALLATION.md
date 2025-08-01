# Installation Guide

This guide will help you install and configure the Artist Portfolio Management System.

## 📋 System Requirements

### Server Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7+ or MariaDB 10.2+
- **Web Server**: Apache or Nginx
- **Storage**: Write permissions for uploads directory

### PHP Extensions Required
- PDO (MySQL)
- GD (Image processing)
- cURL (QR code generation)
- JSON
- Session support

### Recommended
- mod_rewrite (for Apache)
- SSL certificate (for production)
- Composer (for dependency management)

## 🚀 Installation Methods

### Method 1: Quick Install (Recommended)

1. **Download and Extract**
   ```bash
   git clone https://github.com/yourusername/artist-portfolio-management.git
   cd artist-portfolio-management
   ```

2. **Set Permissions**
   ```bash
   chmod 755 -R .
   chmod 777 -R uploads/
   chmod 777 -R config/
   ```

3. **Create Database**
   ```sql
   CREATE DATABASE artistcard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'artistcard_user'@'localhost' IDENTIFIED BY 'your_secure_password';
   GRANT ALL PRIVILEGES ON artistcard.* TO 'artistcard_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **Configure Application**
   - Edit `config/config.php` with your database settings
   - Update `SITE_URL` to match your domain
   - Set secure passwords and email settings

5. **Initialize Database**
   - Run `create_missing_tables.php` in your browser
   - Run `admin/setup_advanced_analytics.php` for analytics

6. **Access Admin Panel**
   - Default login: `admin` / `admin123`
   - **Important**: Change default password immediately!

### Method 2: Manual Installation

1. **Database Setup**
   ```sql
   -- Create database
   CREATE DATABASE artistcard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   -- Import schema (if available)
   mysql -u username -p artistcard < database/schema.sql
   ```

2. **File Configuration**
   ```php
   // config/config.php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'artistcard');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('SITE_URL', 'https://yourdomain.com');
   ```

3. **Directory Structure**
   ```
   /your-web-root/
   ├── admin/           # Admin panel
   ├── assets/          # CSS, JS, images
   ├── classes/         # PHP classes
   ├── config/          # Configuration files
   ├── includes/        # Include files
   ├── public/          # Public pages
   ├── uploads/         # Upload directories
   │   ├── artists/     # Artist avatars
   │   ├── gallery/     # Gallery images
   │   └── qr_codes/    # Generated QR codes
   └── index.php        # Main entry point
   ```

## 🔧 Configuration

### Database Configuration
```php
// config/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'artistcard');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_secure_password');
```

### Site Configuration
```php
define('SITE_URL', 'https://your-domain.com');
define('SITE_NAME', 'Your Gallery Name');
define('ADMIN_EMAIL', 'admin@your-domain.com');
```

### Upload Settings
```php
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
```

### Security Settings
```php
define('HASH_ALGO', 'sha256');
define('SESSION_TIMEOUT', 3600); // 1 hour
```

## 🌐 Web Server Configuration

### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?page=$1 [QSA,L]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"

# File upload security
<Files "*.php">
    Deny from all
</Files>
<FilesMatch "^(index|admin)\.php$">
    Allow from all
</FilesMatch>
```

### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/artist-portfolio;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Security
    location ~ /\. {
        deny all;
    }
    
    location /uploads {
        location ~ \.php$ {
            deny all;
        }
    }
}
```

## 🔒 Security Setup

### 1. Change Default Credentials
```sql
UPDATE admin_users SET 
    password_hash = PASSWORD('your_new_secure_password'),
    email = 'your_email@domain.com'
WHERE username = 'admin';
```

### 2. File Permissions
```bash
# Secure configuration files
chmod 600 config/config.php

# Upload directories
chmod 755 uploads/
chmod 755 uploads/artists/
chmod 755 uploads/gallery/
chmod 755 uploads/qr_codes/

# Prevent execution in uploads
echo "<?php die('Access denied'); ?>" > uploads/.htaccess
```

### 3. Production Settings
```php
// config/config.php - Production
error_reporting(0);
ini_set('display_errors', 0);
define('ENVIRONMENT', 'production');
```

## 📊 Analytics Setup

Run the advanced analytics setup:
```
https://your-domain.com/admin/setup_advanced_analytics.php
```

This creates tables for:
- User journey tracking
- Gallery interactions
- Social media clicks
- Conversion funnels
- Heatmap data

## ✅ Post-Installation

### 1. Test Installation
- [ ] Admin login works
- [ ] Database connection successful
- [ ] File uploads working
- [ ] QR code generation working
- [ ] Analytics tracking active

### 2. Initial Setup
- [ ] Create first artist profile
- [ ] Upload test gallery images
- [ ] Generate QR codes
- [ ] Test public artist page
- [ ] Verify analytics data

### 3. Production Checklist
- [ ] SSL certificate installed
- [ ] Backup system configured
- [ ] Monitoring setup
- [ ] Error logging enabled
- [ ] Performance optimization

## 🆘 Troubleshooting

### Common Issues

**Database Connection Failed**
- Check database credentials in config.php
- Verify database server is running
- Ensure user has proper permissions

**File Upload Issues**
- Check directory permissions (755 for directories, 644 for files)
- Verify PHP upload settings (upload_max_filesize, post_max_size)
- Check disk space

**QR Code Generation Failed**
- Ensure cURL extension is enabled
- Check internet connectivity
- Verify Google Charts API access

**Analytics Not Working**
- Run setup_advanced_analytics.php
- Check database tables exist
- Verify JavaScript is enabled

### Error Logs
Check these locations for error information:
- PHP error log
- Web server error log
- Application logs in `/logs/` directory

## 📞 Support

For installation help:
1. Check this documentation
2. Review error logs
3. Test with minimal configuration
4. Contact support with specific error messages

---

🎉 **Congratulations!** Your Artist Portfolio Management System is now ready to use!
