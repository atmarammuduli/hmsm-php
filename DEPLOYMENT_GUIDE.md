# Hospital Management System - Deployment Guide

This guide provides step-by-step instructions for deploying the Hospital Management System using XAMPP on Windows.

## 📋 Prerequisites

### System Requirements
- **Operating System:** Windows 10/11 (64-bit recommended)
- **RAM:** Minimum 4GB (8GB recommended)
- **Storage:** 2GB free disk space
- **Internet Connection:** For downloading XAMPP and dependencies

### Software Requirements
- **XAMPP:** Version 8.0 or higher
- **Web Browser:** Chrome, Firefox, or Edge (latest version)
- **Text Editor:** Notepad++, VS Code, or any text editor

## 🚀 Installation Steps

### Step 1: Download and Install XAMPP

1. **Download XAMPP:**
   - Visit https://www.apachefriends.org/download.html
   - Download XAMPP for Windows (PHP 8.0+ version)
   - Choose the installer version (recommended)

2. **Install XAMPP:**
   - Run the downloaded installer as Administrator
   - Select components: Apache, MySQL, PHP, phpMyAdmin
   - Choose installation directory: `C:\xampp\` (default)
   - Complete the installation

3. **Start XAMPP Services:**
   - Open XAMPP Control Panel
   - Start Apache service
   - Start MySQL service
   - Verify both services are running (green status)

### Step 2: Download and Extract Project Files

1. **Download Project:**
   - Download the HMS project files
   - Extract to `C:\xampp\htdocs\hmsm-php\`
   - Ensure the folder structure is correct

2. **Verify File Structure:**
   ```
   C:\xampp\htdocs\hmsm-php\
   ├── admin/
   ├── ajax/
   ├── config/
   ├── database/
   ├── includes/
   ├── index.php
   ├── login.php
   └── ...
   ```

### Step 3: Database Setup

1. **Access phpMyAdmin:**
   - Open web browser
   - Navigate to http://localhost/phpmyadmin
   - Login with default credentials (usually no password)

2. **Create Database:**
   - Click "New" in the left sidebar
   - Database name: `hospital_management`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. **Import Database Schema:**
   - Select the `hospital_management` database
   - Click "Import" tab
   - Choose file: `database/schema.sql`
   - Click "Go" to import

4. **Verify Import:**
   - Check that all tables are created
   - Verify sample data is imported
   - Check that default users are created

### Step 4: Configure Application

1. **Update Database Configuration:**
   - Open `config/database.php`
   - Verify database settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Usually empty for XAMPP
   define('DB_NAME', 'hospital_management');
   ```

2. **Set File Permissions:**
   - Right-click on `hmsm-php` folder
   - Properties → Security → Edit
   - Give "Full control" to "Users" group
   - Apply to all subfolders and files

3. **Create Required Directories:**
   - Create `uploads` folder in project root
   - Create `logs` folder in project root
   - Set write permissions for these folders

### Step 5: Configure Apache (Optional)

1. **Enable URL Rewriting:**
   - Open `C:\xampp\apache\conf\httpd.conf`
   - Find and uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
   - Restart Apache service

2. **Configure Virtual Host (Optional):**
   - Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
   - Add virtual host configuration:
   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:/xampp/htdocs/hmsm-php"
       ServerName hms.local
       <Directory "C:/xampp/htdocs/hmsm-php">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

### Step 6: Test Installation

1. **Access Application:**
   - Open web browser
   - Navigate to http://localhost/hmsm-php
   - You should see the login page

2. **Test Login:**
   - Use admin credentials: admin@hospital.com / admin123
   - Verify you can access the admin dashboard
   - Test other user roles

3. **Verify Functionality:**
   - Test patient registration
   - Test appointment booking
   - Test billing creation
   - Check all modules are working

## 🔧 Configuration Options

### PHP Configuration

1. **Update PHP Settings:**
   - Open `C:\xampp\php\php.ini`
   - Adjust memory limit: `memory_limit = 256M`
   - Set upload limits: `upload_max_filesize = 10M`
   - Enable extensions: `extension=pdo_mysql`

2. **Restart Apache:**
   - Restart Apache service in XAMPP Control Panel

### Database Configuration

1. **MySQL Settings:**
   - Open `C:\xampp\mysql\bin\my.ini`
   - Adjust `max_connections = 100`
   - Set `innodb_buffer_pool_size = 128M`

2. **Restart MySQL:**
   - Restart MySQL service in XAMPP Control Panel

### Security Configuration

1. **Change Default Passwords:**
   - Change MySQL root password
   - Update database configuration accordingly

2. **Secure phpMyAdmin:**
   - Set strong password for phpMyAdmin
   - Restrict access to localhost only

## 🚨 Troubleshooting

### Common Issues and Solutions

#### Issue: "Database connection failed"
**Solution:**
- Check if MySQL service is running
- Verify database credentials in `config/database.php`
- Ensure database `hospital_management` exists

#### Issue: "Permission denied" errors
**Solution:**
- Check file permissions for uploads and logs folders
- Ensure web server has write access
- Run XAMPP as Administrator

#### Issue: "Page not found" errors
**Solution:**
- Check if Apache service is running
- Verify file path is correct
- Check Apache error logs

#### Issue: "Session start" errors
**Solution:**
- Check PHP session configuration
- Ensure session directory is writable
- Clear browser cookies and cache

#### Issue: "Class not found" errors
**Solution:**
- Check PHP autoload configuration
- Verify all files are in correct locations
- Check PHP error logs

### Performance Optimization

1. **Enable OPcache:**
   - Open `php.ini`
   - Uncomment: `zend_extension=opcache`
   - Set: `opcache.enable=1`

2. **Optimize MySQL:**
   - Adjust `innodb_buffer_pool_size`
   - Enable query cache
   - Regular database maintenance

3. **Optimize Apache:**
   - Enable compression
   - Set appropriate timeout values
   - Configure caching headers

## 📊 Monitoring and Maintenance

### Regular Maintenance Tasks

1. **Database Maintenance:**
   - Regular backups
   - Clean up old logs
   - Optimize tables

2. **File System Maintenance:**
   - Clean up temporary files
   - Monitor disk space
   - Update application files

3. **Security Updates:**
   - Keep XAMPP updated
   - Update PHP version
   - Apply security patches

### Backup Procedures

1. **Database Backup:**
   ```bash
   mysqldump -u root -p hospital_management > backup_$(date +%Y%m%d).sql
   ```

2. **File Backup:**
   - Copy entire `hmsm-php` folder
   - Include uploads and logs directories
   - Store backups in secure location

### Monitoring

1. **Check Logs:**
   - Apache error logs: `C:\xampp\apache\logs\error.log`
   - PHP error logs: `C:\xampp\php\logs\php_error_log`
   - Application logs: `hmsm-php/logs/`

2. **Monitor Performance:**
   - Check system resources
   - Monitor database performance
   - Track user activity

## 🔒 Security Considerations

### Production Deployment

1. **Change Default Credentials:**
   - Update all default passwords
   - Use strong, unique passwords
   - Enable two-factor authentication

2. **Secure Configuration:**
   - Disable error reporting in production
   - Use HTTPS for all communications
   - Implement proper access controls

3. **Regular Security Audits:**
   - Check for vulnerabilities
   - Update dependencies
   - Monitor access logs

### Firewall Configuration

1. **Restrict Access:**
   - Allow only necessary ports
   - Block unnecessary services
   - Use VPN for remote access

2. **Network Security:**
   - Use secure protocols
   - Implement intrusion detection
   - Regular security updates

## 📞 Support and Resources

### Documentation
- XAMPP Documentation: https://www.apachefriends.org/docs/
- PHP Documentation: https://www.php.net/docs.php
- MySQL Documentation: https://dev.mysql.com/doc/

### Community Support
- XAMPP Forums: https://community.apachefriends.org/
- PHP Community: https://www.php.net/support.php
- Stack Overflow: https://stackoverflow.com/

### Professional Support
- Contact system administrator
- Hire PHP/MySQL consultant
- Consider managed hosting solutions

## 🎯 Next Steps

After successful deployment:

1. **User Training:**
   - Train staff on system usage
   - Create user manuals
   - Conduct practice sessions

2. **Data Migration:**
   - Import existing patient data
   - Migrate historical records
   - Verify data integrity

3. **System Customization:**
   - Customize hospital information
   - Configure user roles
   - Set up reporting preferences

4. **Go Live:**
   - Plan go-live date
   - Prepare backup procedures
   - Monitor system performance

---

**Note:** This deployment guide is for educational and testing purposes. For production deployment, additional security measures and professional consultation are recommended.
