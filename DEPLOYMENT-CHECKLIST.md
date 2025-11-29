# Deployment Checklist

Use this checklist when deploying to production.

## Pre-Deployment

- [ ] **Backup current production** (if updating existing site)
- [ ] **Test locally** - Ensure everything works on your local machine
- [ ] **Review code** - Check for any hardcoded localhost URLs or test data
- [ ] **Update dependencies** - Ensure all required PHP extensions are available

## Files to Update

- [ ] **config.php** - Update with production database credentials
- [ ] **base_url** - Set to match your domain/subdirectory
- [ ] **Admin password** - Use hashed password, not plain text
- [ ] **Remove test files**:
  - [ ] Delete `public/check.php`
  - [ ] Delete `test-url.php` (if exists)
  - [ ] Delete any other diagnostic/test files

## Database Setup

- [ ] **Create production database**
- [ ] **Create database user** with appropriate permissions
- [ ] **Import schema**: `database/schema.sql`
- [ ] **Verify tables created**: `rooms` and `bookings`
- [ ] **Test database connection** from production server

## File Upload

- [ ] **Upload all files** to server (via FTP/SFTP/cPanel)
- [ ] **Verify file structure** is correct
- [ ] **Set file permissions**:
  - Directories: `755`
  - PHP files: `644`
  - Config files: `644` (readable, not writable)

## Server Configuration

- [ ] **PHP version** - Ensure PHP 8.0+ is installed
- [ ] **MySQL/MariaDB** - Ensure database server is running
- [ ] **Apache mod_rewrite** - Enable if using .htaccess
- [ ] **Error reporting** - Disable `display_errors` in production

## Security

- [ ] **Strong admin password** - Use password hash, not plain text
- [ ] **Database password** - Use strong, unique password
- [ ] **File permissions** - Restrict write access where possible
- [ ] **SSL/HTTPS** - Install SSL certificate (Let's Encrypt is free)
- [ ] **Hide sensitive files** - Ensure config.php is not web-accessible

## Testing

- [ ] **Homepage loads** - Check `http://yourdomain.com/`
- [ ] **Rooms display** - Verify room listings show correctly
- [ ] **Room details** - Click on a room, verify details page works
- [ ] **Booking form** - Test booking submission
- [ ] **Availability check** - Test the "Check Availability" button
- [ ] **Admin login** - Test admin panel access
- [ ] **View bookings** - Verify admin can see bookings
- [ ] **CSS/JS loading** - Check browser console for errors
- [ ] **Mobile responsive** - Test on mobile device

## Post-Deployment

- [ ] **Monitor error logs** - Check for any PHP errors
- [ ] **Test booking flow** - Make a test booking end-to-end
- [ ] **Verify emails** (if email functionality added later)
- [ ] **Performance check** - Ensure pages load quickly
- [ ] **Backup schedule** - Set up regular database backups

## Common Issues & Solutions

### 404 Errors
- Check `base_url` in config.php
- Verify .htaccess is working
- Check file paths

### Database Connection Failed
- Verify credentials in config.php
- Check database server is running
- Ensure database user has permissions
- Check if host allows connections

### CSS/JS Not Loading
- Check `base_url` in config.php
- Verify file paths in browser console
- Check file permissions

### Admin Login Not Working
- Verify password in config.php
- Check if using hashed password correctly
- Clear browser cookies/session

## Support

If you encounter issues:
1. Check error logs on your server
2. Enable error display temporarily (for debugging only)
3. Test database connection separately
4. Verify all file paths are correct

