# Hospital Management System - XAMPP Deployment Guide

This guide explains how to deploy the Hospital Management System using XAMPP on Windows, providing an alternative to the Docker-based deployment.

## Prerequisites

Before running the deployment script, ensure you have the following software installed:

### Required Software

1. **XAMPP** - Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Includes Apache, MySQL, PHP, and phpMyAdmin
   - Install to default location (C:\xampp)

2. **Java 11 or higher** - Download from [https://www.oracle.com/java/technologies/downloads/](https://www.oracle.com/java/technologies/downloads/)
   - Required for running automated tests
   - Add to system PATH

3. **Apache Maven** - Download from [https://maven.apache.org/download.cgi](https://maven.apache.org/download.cgi)
   - Required for building and running automated tests
   - Add to system PATH

4. **Google Chrome** - Download from [https://www.google.com/chrome/](https://www.google.com/chrome/)
   - Required for automated testing
   - Install to default location

## Quick Start

### Option 1: Automated Deployment (Recommended)

1. **Open Command Prompt as Administrator**
   ```cmd
   # Navigate to the project directory
   cd C:\path\to\hmsm-php
   
   # Run the deployment script
   install_deploy_xampp.bat
   ```

2. **Follow the interactive prompts:**
   - The script will check for required software
   - Install missing components (with download links)
   - Deploy the application to XAMPP
   - Optionally run automated tests

### Option 2: Command Line Parameters

```cmd
# Remove existing application and deploy fresh
install_deploy_xampp.bat --remove-app

# Keep existing application and skip deployment
install_deploy_xampp.bat --keep-app

# Run tests after deployment
install_deploy_xampp.bat --run-tests

# Skip automated testing
install_deploy_xampp.bat --no-run-tests

# Combine parameters
install_deploy_xampp.bat --remove-app --run-tests
```

## What the Script Does

### 1. Software Verification
- Checks for XAMPP installation and starts services
- Verifies Java 11+ installation
- Confirms Maven is available
- Ensures Chrome is installed for testing

### 2. Database Setup
- Creates MySQL database named `hms`
- Imports database schema from `database/schema.sql`
- Loads demo data from `database/demo_data.sql`

### 3. Application Deployment
- Copies application files to `C:\xampp\htdocs\hms\`
- Creates `.htaccess` for URL rewriting
- Configures Apache for PHP application

### 4. Automated Testing
- Runs comprehensive Selenium test suite
- Tests all user roles and functionalities
- Generates test reports
- Launches tests in separate window for monitoring

## Manual Deployment (Alternative)

If you prefer to deploy manually:

### 1. Start XAMPP Services
```cmd
# Start XAMPP Control Panel
C:\xampp\xampp-control.exe

# Or start services via command line
C:\xampp\apache\bin\httpd.exe -k start
C:\xampp\mysql\bin\mysqld.exe --defaults-file="C:\xampp\mysql\bin\my.ini" --standalone
```

### 2. Setup Database
```cmd
# Create database
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE hms;"

# Import schema
C:\xampp\mysql\bin\mysql.exe -u root hms < database\schema.sql

# Import demo data
C:\xampp\mysql\bin\mysql.exe -u root hms < database\demo_data.sql
```

### 3. Deploy Application
```cmd
# Copy files to htdocs
xcopy /E /I /Y . C:\xampp\htdocs\hms\

# Create .htaccess for URL rewriting
echo RewriteEngine On > C:\xampp\htdocs\hms\.htaccess
echo RewriteCond %{REQUEST_FILENAME} !-f >> C:\xampp\htdocs\hms\.htaccess
echo RewriteCond %{REQUEST_FILENAME} !-d >> C:\xampp\htdocs\hms\.htaccess
echo RewriteRule ^(.*)$ index.php [QSA,L] >> C:\xampp\htdocs\hms\.htaccess
```

## Accessing the Application

Once deployed, access the application at:
- **URL**: http://localhost/hms/
- **Admin Login**: admin@hospital.com / admin123
- **Doctor Login**: doctor@hospital.com / doctor123
- **Patient Login**: patient@hospital.com / patient123

## Running Tests

### Automated Tests
```cmd
# Run all tests
cd tests\automated
mvn test

# Run specific test suite
mvn test -Dtest=com.hms.tests.testcases.AuthenticationTests

# Run with visible browser
bash run_tests.sh all --headless=false
```

### Manual Tests
- Follow the test documentation in `tests/manual/`
- Test all user roles and functionalities
- Verify security features
- Check UI/UX components

## Troubleshooting

### Common Issues

1. **Port 80 or 3306 already in use**
   - Stop conflicting services
   - Use XAMPP Control Panel to manage ports
   - Check Windows Services for conflicting applications

2. **Java not found**
   - Install Java 11+ and add to PATH
   - Restart command prompt after installation
   - Verify with `java -version`

3. **Maven not found**
   - Install Maven and add to PATH
   - Verify with `mvn -version`

4. **Database connection failed**
   - Ensure MySQL is running in XAMPP
   - Check MySQL credentials
   - Verify database exists

5. **Application not accessible**
   - Check Apache is running
   - Verify files copied to htdocs
   - Check Apache error logs

### Log Files
- **Apache Logs**: `C:\xampp\apache\logs\`
- **MySQL Logs**: `C:\xampp\mysql\data\`
- **PHP Logs**: `C:\xampp\php\logs\`
- **Test Reports**: `tests\automated\target\surefire-reports\`

## File Structure

```
hmsm-php/
├── install_deploy_xampp.bat    # Windows deployment script
├── install_deploy_docker.sh    # Linux/Mac deployment script
├── XAMPP_DEPLOYMENT_GUIDE.md   # This guide
├── admin/                      # Admin panel files
├── doctor/                     # Doctor panel files
├── patient/                    # Patient panel files
├── database/                   # Database files
│   ├── schema.sql             # Database schema
│   └── demo_data.sql          # Demo data
├── tests/                      # Test files
│   ├── automated/             # Selenium tests
│   └── manual/                # Manual test documentation
└── includes/                   # Common includes
```

## Differences from Docker Deployment

| Feature | Docker Script | XAMPP Script |
|---------|---------------|--------------|
| **Platform** | Linux/Mac | Windows |
| **Web Server** | Docker Apache | XAMPP Apache |
| **Database** | Docker MySQL | XAMPP MySQL |
| **PHP** | Docker PHP | XAMPP PHP |
| **Deployment** | Container-based | File copy to htdocs |
| **Ports** | 8080, 3306 | 80, 3306 |
| **URL** | http://localhost:8080 | http://localhost/hms/ |

## Support

For issues or questions:
1. Check the troubleshooting section above
2. Review log files for error details
3. Ensure all prerequisites are installed
4. Verify XAMPP services are running
5. Check Windows firewall settings

## Next Steps

After successful deployment:
1. Test all user roles and functionalities
2. Run the automated test suite
3. Review test reports
4. Configure additional settings as needed
5. Set up production environment if required
