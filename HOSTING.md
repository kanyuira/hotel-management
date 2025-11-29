# How to Host the Hotel Management Application

## Current Setup (Local Development)
Your application is currently running locally at:
- URL: `http://localhost/Hotel%20Management/public/`
- Database: `hotel_management` on local MySQL
- Status: ✅ Fully functional

---

## Hosting Options

### Option 1: Shared Web Hosting (Easiest - Recommended for Beginners)

**Best for:** Small to medium websites, beginners
**Providers:** Bluehost, HostGator, SiteGround, cPanel hosts

#### Steps:
1. **Purchase hosting** with PHP 8.0+ and MySQL support
2. **Upload files** via FTP/cPanel File Manager:
   - Upload entire project folder to `public_html/` or `htdocs/`
   - Or upload `public/` contents to root and adjust paths
3. **Create database** via cPanel MySQL Database:
   - Create database (e.g., `yourname_hotel`)
   - Create database user
   - Import `database/schema.sql`
4. **Update config.php**:
   ```php
   'db' => [
       'host' => 'localhost', // Usually 'localhost' on shared hosting
       'database' => 'yourname_hotel',
       'username' => 'yourname_dbuser',
       'password' => 'your_db_password',
   ],
   'app' => [
       'base_url' => '/', // If in root, or '/subfolder/' if in subdirectory
   ],
   ```
5. **Set admin password** in config.php
6. **Test** your domain

---

### Option 2: VPS (Virtual Private Server)

**Best for:** More control, better performance
**Providers:** DigitalOcean, Linode, Vultr, AWS EC2

#### Steps:
1. **Create VPS** (Ubuntu 20.04+ recommended)
2. **Install LAMP Stack**:
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql php-mbstring
   ```
3. **Setup MySQL**:
   ```bash
   sudo mysql_secure_installation
   sudo mysql -u root -p
   CREATE DATABASE hotel_management;
   CREATE USER 'hotel_user'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON hotel_management.* TO 'hotel_user'@'localhost';
   FLUSH PRIVILEGES;
   ```
4. **Upload files** via SFTP/SCP:
   ```bash
   scp -r "Hotel Management" user@your-server-ip:/var/www/html/
   ```
5. **Set permissions**:
   ```bash
   sudo chown -R www-data:www-data /var/www/html/Hotel\ Management
   sudo chmod -R 755 /var/www/html/Hotel\ Management
   ```
6. **Import database**:
   ```bash
   mysql -u hotel_user -p hotel_management < database/schema.sql
   ```
7. **Configure Apache** (if needed):
   - Enable mod_rewrite: `sudo a2enmod rewrite`
   - Restart Apache: `sudo systemctl restart apache2`
8. **Update config.php** with production credentials
9. **Setup domain** (point DNS to your server IP)

---

### Option 3: Cloud Platforms

#### A. Heroku (Easy, but requires adjustments)
- Add `Procfile` and `composer.json`
- Use Heroku Postgres (requires code changes)
- More complex setup

#### B. AWS/Azure/GCP
- Similar to VPS setup
- More scalable
- Requires cloud knowledge

---

## Important Changes for Production

### 1. Security Updates

#### Update `src/inc/config.php`:
```php
<?php
return [
    'db' => [
        'host' => 'localhost', // Use 'localhost' not '127.0.0.1' on most hosts
        'port' => 3306,
        'database' => 'your_production_db',
        'username' => 'your_db_user',
        'password' => 'strong_password_here', // Use strong password!
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => '/', // Adjust based on your domain/subdirectory
    ],
    'admin' => [
        // Use a STRONG password hash in production!
        'password' => password_hash('your-very-strong-password', PASSWORD_DEFAULT),
        // Or generate hash: php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
    ],
];
```

### 2. File Permissions
- Config files: `644` (readable by web server, not writable)
- Directories: `755`
- PHP files: `644`

### 3. Remove Test Files
Delete these before going live:
- `public/check.php` (diagnostic script)
- `test-url.php` (if exists)
- `README-URLS.md` (optional)

### 4. Error Handling
For production, disable error display:
```php
// Add to top of public/index.php and other entry points
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
```

### 5. HTTPS/SSL
- Get SSL certificate (Let's Encrypt is free)
- Force HTTPS redirects
- Update `base_url` to use `https://` if needed

---

## Quick Deployment Checklist

- [ ] Database created and schema imported
- [ ] Config.php updated with production credentials
- [ ] Admin password set (use hash, not plain text)
- [ ] Base URL configured correctly
- [ ] File permissions set properly
- [ ] Test files removed
- [ ] Error display disabled
- [ ] SSL certificate installed (if using HTTPS)
- [ ] Domain DNS configured
- [ ] Test all functionality (booking, admin login)

---

## Common Issues

### Issue: 404 Errors
**Solution:** Check `base_url` in config.php matches your domain path

### Issue: Database Connection Failed
**Solution:** 
- Verify database credentials
- Check if host allows remote connections
- Ensure database user has proper permissions

### Issue: CSS/JS Not Loading
**Solution:** 
- Check `base_url` in config.php
- Verify file paths
- Check browser console for 404 errors

### Issue: Admin Login Not Working
**Solution:**
- Verify password in config.php
- Check if sessions are working
- Clear browser cookies

---

## Recommended Hosting Providers

### Budget-Friendly:
- **Shared Hosting:** Bluehost, HostGator ($3-10/month)
- **VPS:** DigitalOcean, Vultr ($5-10/month)

### Professional:
- **Managed Hosting:** WP Engine, Kinsta
- **Cloud:** AWS, Google Cloud, Azure

---

## Need Help?

1. Check your hosting provider's documentation
2. Contact their support for PHP/MySQL setup
3. Test locally first before deploying
4. Keep backups of your database and files

