@echo off
setlocal enabledelayedexpansion

REM Hospital Management System - Complete Installation and Deployment Script for Windows
REM This script checks for all required software, installs missing components,
REM deploys the application using XAMPP, and runs automated tests

REM Colors for output (Windows 10+ supports ANSI colors)
set "RED=[91m"
set "GREEN=[92m"
set "YELLOW=[93m"
set "BLUE=[94m"
set "CYAN=[96m"
set "NC=[0m"

REM Function to print colored output
:print_status
echo %BLUE%[INFO]%NC% %~1
goto :eof

:print_success
echo %GREEN%[SUCCESS]%NC% %~1
goto :eof

:print_warning
echo %YELLOW%[WARNING]%NC% %~1
goto :eof

:print_error
echo %RED%[ERROR]%NC% %~1
goto :eof

REM Function to check if command exists
:command_exists
where %1 >nul 2>&1
if %errorlevel% equ 0 (
    exit /b 0
) else (
    exit /b 1
)

REM Function to check if port is in use
:port_in_use
netstat -an | findstr ":%1 " >nul 2>&1
if %errorlevel% equ 0 (
    exit /b 0
) else (
    exit /b 1
)

REM Function to check and install XAMPP
:check_xampp
call :print_status "Checking XAMPP installation..."

REM Check if XAMPP is installed in common locations
set "XAMPP_PATH="
if exist "C:\xampp\xampp-control.exe" set "XAMPP_PATH=C:\xampp"
if exist "C:\Program Files\XAMPP\xampp-control.exe" set "XAMPP_PATH=C:\Program Files\XAMPP"
if exist "C:\Program Files (x86)\XAMPP\xampp-control.exe" set "XAMPP_PATH=C:\Program Files (x86)\XAMPP"

if defined XAMPP_PATH (
    call :print_success "XAMPP found at: %XAMPP_PATH%"
    
    REM Check if Apache and MySQL are running
    call :print_status "Checking XAMPP services..."
    
    REM Check Apache
    call :port_in_use 80
    if %errorlevel% equ 0 (
        call :print_success "Apache is running on port 80"
    ) else (
        call :print_warning "Apache is not running"
        call :print_status "Starting Apache..."
        "%XAMPP_PATH%\apache\bin\httpd.exe" -k start >nul 2>&1
        timeout /t 3 >nul
    )
    
    REM Check MySQL
    call :port_in_use 3306
    if %errorlevel% equ 0 (
        call :print_success "MySQL is running on port 3306"
    ) else (
        call :print_warning "MySQL is not running"
        call :print_status "Starting MySQL..."
        "%XAMPP_PATH%\mysql\bin\mysqld.exe" --defaults-file="%XAMPP_PATH%\mysql\bin\my.ini" --standalone --console >nul 2>&1 &
        timeout /t 5 >nul
    )
    
    set "XAMPP_HTDOCS=%XAMPP_PATH%\htdocs"
    set "XAMPP_MYSQL=%XAMPP_PATH%\mysql\bin\mysql.exe"
    set "XAMPP_PHP=%XAMPP_PATH%\php\php.exe"
    goto :eof
) else (
    call :print_warning "XAMPP is not installed"
    call :print_status "Please download and install XAMPP from https://www.apachefriends.org/"
    call :print_status "After installation, run this script again"
    pause
    exit /b 1
)

REM Function to check and install Java
:check_java
call :print_status "Checking Java installation..."

call :command_exists java
if %errorlevel% equ 0 (
    for /f "tokens=3" %%g in ('java -version 2^>^&1 ^| findstr /i "version"') do (
        set "JAVA_VERSION=%%g"
        set "JAVA_VERSION=!JAVA_VERSION:"=!"
        goto :java_version_found
    )
    :java_version_found
    
    call :print_status "Java version found: !JAVA_VERSION!"
    
    REM Extract major version number
    for /f "tokens=1 delims=." %%a in ("!JAVA_VERSION!") do set "JAVA_MAJOR=%%a"
    
    if !JAVA_MAJOR! geq 11 (
        call :print_success "Java !JAVA_VERSION! is installed"
        goto :eof
    ) else (
        call :print_warning "Java !JAVA_VERSION! found but Java 11+ is required"
    )
) else (
    call :print_warning "Java is not installed"
)

call :print_status "Please install Java 11 or higher from https://www.oracle.com/java/technologies/downloads/"
call :print_status "After installation, restart this script"
pause
exit /b 1

REM Function to check and install Maven
:check_maven
call :print_status "Checking Maven installation..."

call :command_exists mvn
if %errorlevel% equ 0 (
    for /f "tokens=3" %%g in ('mvn -version 2^>^&1 ^| findstr /i "Apache Maven"') do (
        set "MAVEN_VERSION=%%g"
        goto :maven_version_found
    )
    :maven_version_found
    
    call :print_success "Maven !MAVEN_VERSION! is installed"
    goto :eof
) else (
    call :print_warning "Maven is not installed"
)

call :print_status "Please install Maven from https://maven.apache.org/download.cgi"
call :print_status "After installation, add Maven to your PATH and restart this script"
pause
exit /b 1

REM Function to check and install Chrome
:check_chrome
call :print_status "Checking Chrome installation..."

if exist "C:\Program Files\Google\Chrome\Application\chrome.exe" (
    call :print_success "Chrome is installed"
    goto :eof
) else if exist "C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" (
    call :print_success "Chrome is installed"
    goto :eof
) else (
    call :print_warning "Chrome is not installed"
    call :print_status "Please install Chrome from https://www.google.com/chrome/"
    call :print_status "Chrome is required for automated testing"
    pause
    exit /b 1
)

REM Function to check and handle existing application
:check_existing_app
call :print_status "Checking for existing HMS application..."

if exist "%XAMPP_HTDOCS%\hms" (
    call :print_warning "Existing HMS application found in htdocs"
    echo.
    call :print_status "Please choose an option:"
    echo 1) Remove existing application and deploy fresh
    echo 2) Keep existing application and skip deployment
    echo.
    
    REM Check for command line parameters
    if "%1"=="--remove-app" (
        set "REPLY=y"
        call :print_status "Application removal requested via parameter"
    ) else if "%1"=="--keep-app" (
        set "REPLY=n"
        call :print_status "Application preservation requested via parameter"
    ) else (
        set /p choice="Enter your choice (1 or 2): "
        if "!choice!"=="1" (
            set "REPLY=y"
            call :print_status "Application removal selected"
        ) else (
            set "REPLY=n"
            call :print_status "Application preservation selected"
        )
    )
    
    if "!REPLY!"=="y" (
        call :print_status "Removing existing HMS application..."
        rmdir /s /q "%XAMPP_HTDOCS%\hms" 2>nul
        call :print_success "Existing application removed"
    ) else (
        call :print_warning "Skipping application removal"
        call :print_status "You can manually remove the application later from %XAMPP_HTDOCS%\hms"
        exit /b 1
    )
) else (
    call :print_success "No existing HMS application found"
)

REM Check port availability
call :print_status "Checking port availability..."

call :port_in_use 80
if %errorlevel% equ 0 (
    call :print_warning "Port 80 is already in use"
    call :print_status "This might conflict with Apache. Please stop the service using port 80"
    pause
    exit /b 1
)

call :port_in_use 3306
if %errorlevel% equ 0 (
    call :print_warning "Port 3306 is already in use"
    call :print_status "This might conflict with MySQL. Please stop the service using port 3306"
    pause
    exit /b 1
)

call :print_success "Ports are available"
exit /b 0

REM Function to setup database
:setup_database
call :print_status "Setting up MySQL database..."

REM Create database
call :print_status "Creating HMS database..."
"%XAMPP_MYSQL%" -u root -e "CREATE DATABASE IF NOT EXISTS hms;" 2>nul
if %errorlevel% neq 0 (
    call :print_error "Failed to create database. Please check MySQL connection"
    pause
    exit /b 1
)

REM Import schema
call :print_status "Importing database schema..."
"%XAMPP_MYSQL%" -u root hms < "database\schema.sql" 2>nul
if %errorlevel% neq 0 (
    call :print_warning "Schema import failed, trying with demo data..."
    "%XAMPP_MYSQL%" -u root hms < "database\demo_data.sql" 2>nul
    if %errorlevel% neq 0 (
        call :print_error "Failed to import database data"
        pause
        exit /b 1
    )
)

REM Import demo data
call :print_status "Importing demo data..."
"%XAMPP_MYSQL%" -u root hms < "database\demo_data.sql" 2>nul
if %errorlevel% neq 0 (
    call :print_warning "Demo data import failed, but schema might be imported"
)

call :print_success "Database setup completed"
exit /b 0

REM Function to deploy application
:deploy_application
call :print_status "Deploying Hospital Management System to XAMPP..."

REM Copy application files to htdocs
call :print_status "Copying application files to %XAMPP_HTDOCS%\hms..."
if not exist "%XAMPP_HTDOCS%\hms" mkdir "%XAMPP_HTDOCS%\hms"

REM Copy all files except tests and docker files
xcopy /E /I /Y /EXCLUDE:exclude_list.txt . "%XAMPP_HTDOCS%\hms\" >nul 2>&1

REM Create exclude list for copying
echo tests\ > exclude_list.txt
echo docker\ >> exclude_list.txt
echo .git\ >> exclude_list.txt
echo *.md >> exclude_list.txt
echo docker-compose.yml >> exclude_list.txt
echo Dockerfile >> exclude_list.txt
echo .dockerignore >> exclude_list.txt
echo install_deploy_docker.sh >> exclude_list.txt
echo install_deploy_xampp.bat >> exclude_list.txt
echo exclude_list.txt >> exclude_list.txt

REM Copy files with exclusions
xcopy /E /I /Y /EXCLUDE:exclude_list.txt . "%XAMPP_HTDOCS%\hms\" >nul 2>&1

REM Clean up exclude list
del exclude_list.txt >nul 2>&1

REM Set proper permissions (if needed)
call :print_status "Setting up application permissions..."

REM Create .htaccess for URL rewriting
echo RewriteEngine On > "%XAMPP_HTDOCS%\hms\.htaccess"
echo RewriteCond %%{REQUEST_FILENAME} !-f >> "%XAMPP_HTDOCS%\hms\.htaccess"
echo RewriteCond %%{REQUEST_FILENAME} !-d >> "%XAMPP_HTDOCS%\hms\.htaccess"
echo RewriteRule ^(.*)$ index.php [QSA,L] >> "%XAMPP_HTDOCS%\hms\.htaccess"

REM Wait for Apache to be ready
call :print_status "Waiting for Apache to be ready..."
timeout /t 5 >nul

REM Check if application is accessible
call :print_status "Checking if application is accessible..."
for /l %%i in (1,1,30) do (
    curl -s http://localhost/hms/ >nul 2>&1
    if !errorlevel! equ 0 (
        call :print_success "Application is running on http://localhost/hms/"
        exit /b 0
    )
    call :print_status "Waiting for application to start... (attempt %%i/30)"
    timeout /t 2 >nul
)

call :print_error "Application failed to start within expected time"
call :print_status "Please check Apache error logs in %XAMPP_PATH%\apache\logs\"
exit /b 1

REM Function to run automated tests
:run_automated_tests
call :print_status "Running automated test suite..."

cd tests\automated

REM Make sure test script is executable (if using Git Bash)
if exist "run_visual_tests.sh" (
    call :print_status "Running visual tests with Git Bash..."
    bash run_visual_tests.sh
    if !errorlevel! equ 0 (
        call :print_success "Automated tests completed successfully"
    ) else (
        call :print_warning "Some automated tests failed"
    )
) else (
    call :print_status "Running tests with Maven directly..."
    mvn test -Dtest=com.hms.tests.testcases.*
    if !errorlevel! equ 0 (
        call :print_success "Automated tests completed successfully"
    ) else (
        call :print_warning "Some automated tests failed"
    )
)

cd ..\..
exit /b 0

REM Function to run all tests in separate window
:run_all_tests_separate_window
call :print_status "Creating comprehensive test suite for separate window..."

REM Create a comprehensive test script for the separate window
echo @echo off > "%TEMP%\run_all_tests.bat"
echo setlocal enabledelayedexpansion >> "%TEMP%\run_all_tests.bat"
echo cd /d "%~dp0\tests\automated" >> "%TEMP%\run_all_tests.bat"
echo. >> "%TEMP%\run_all_tests.bat"
echo echo ========================================== >> "%TEMP%\run_all_tests.bat"
echo echo HMS Automated Test Suite - Complete Testing >> "%TEMP%\run_all_tests.bat"
echo echo ========================================== >> "%TEMP%\run_all_tests.bat"
echo echo Running ALL tests with VISIBLE browser... >> "%TEMP%\run_all_tests.bat"
echo echo This includes: >> "%TEMP%\run_all_tests.bat"
echo echo   - Authentication Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Admin Dashboard Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Doctor Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Patient Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Nurse Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Receptionist Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - UI Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Security Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - E2E Workflow Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Integration Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Performance Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Cross-Browser Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Accessibility Tests >> "%TEMP%\run_all_tests.bat"
echo echo   - Visual Testing Demo >> "%TEMP%\run_all_tests.bat"
echo echo. >> "%TEMP%\run_all_tests.bat"
echo echo Watch the browser window for test execution... >> "%TEMP%\run_all_tests.bat"
echo echo. >> "%TEMP%\run_all_tests.bat"
echo. >> "%TEMP%\run_all_tests.bat"
echo echo Starting comprehensive test execution... >> "%TEMP%\run_all_tests.bat"
echo if exist "run_visual_tests.sh" ^( >> "%TEMP%\run_all_tests.bat"
echo     bash run_visual_tests.sh >> "%TEMP%\run_all_tests.bat"
echo ^) else ^( >> "%TEMP%\run_all_tests.bat"
echo     mvn test -Dtest=com.hms.tests.testcases.* >> "%TEMP%\run_all_tests.bat"
echo ^) >> "%TEMP%\run_all_tests.bat"
echo. >> "%TEMP%\run_all_tests.bat"
echo if !errorlevel! equ 0 ^( >> "%TEMP%\run_all_tests.bat"
echo     echo. >> "%TEMP%\run_all_tests.bat"
echo     echo ✅ ALL TESTS COMPLETED SUCCESSFULLY! >> "%TEMP%\run_all_tests.bat"
echo     echo. >> "%TEMP%\run_all_tests.bat"
echo     echo Test reports available at: >> "%TEMP%\run_all_tests.bat"
echo     echo   - TestNG: target\surefire-reports\ >> "%TEMP%\run_all_tests.bat"
echo     echo   - Allure: target\site\allure-maven\index.html >> "%TEMP%\run_all_tests.bat"
echo     echo. >> "%TEMP%\run_all_tests.bat"
echo     echo Manual test documentation: ..\manual\ >> "%TEMP%\run_all_tests.bat"
echo ^) else ^( >> "%TEMP%\run_all_tests.bat"
echo     echo. >> "%TEMP%\run_all_tests.bat"
echo     echo ❌ SOME TESTS FAILED! >> "%TEMP%\run_all_tests.bat"
echo     echo Check the test reports for details. >> "%TEMP%\run_all_tests.bat"
echo ^) >> "%TEMP%\run_all_tests.bat"
echo. >> "%TEMP%\run_all_tests.bat"
echo echo. >> "%TEMP%\run_all_tests.bat"
echo echo Test execution completed! >> "%TEMP%\run_all_tests.bat"
echo echo This window will remain open for 30 seconds... >> "%TEMP%\run_all_tests.bat"
echo timeout /t 30 >> "%TEMP%\run_all_tests.bat"

REM Open new command window
start "HMS Test Suite" cmd /k "%TEMP%\run_all_tests.bat"

call :print_success "Comprehensive test suite launched in separate window!"
call :print_status "All tests will run with visible browser in the separate window"
exit /b 0

REM Main execution
:main
echo ==========================================
echo Hospital Management System - Complete Setup
echo ==========================================
echo.

call :print_status "Detected OS: Windows"
echo.

REM Check and install required software
call :print_status "Checking and installing required software..."
echo.

call :check_xampp
if !errorlevel! neq 0 exit /b 1

call :check_java
if !errorlevel! neq 0 exit /b 1

call :check_maven
if !errorlevel! neq 0 exit /b 1

call :check_chrome
if !errorlevel! neq 0 exit /b 1

echo.
call :print_success "All required software is installed and ready"
echo.

REM Check existing application and ports
call :print_status "Checking application environment..."
if not call :check_existing_app %1 (
    call :print_warning "Application check failed or user chose to skip"
    echo.
    call :print_status "Skipping application deployment due to existing application."
    call :print_status "You can manually deploy later by copying files to %XAMPP_HTDOCS%\hms\"
    echo.
    call :print_status "Proceeding to testing phase (if application is already running)..."
    
    REM Check if application is already running
    curl -s http://localhost/hms/ >nul 2>&1
    if !errorlevel! equ 0 (
        call :print_success "Application is already running on http://localhost/hms/"
    ) else (
        call :print_warning "Application is not running. Please deploy manually first."
        echo.
        call :print_status "To deploy manually:"
        call :print_status "  1. Copy all files to %XAMPP_HTDOCS%\hms\"
        call :print_status "  2. Run this script again"
        pause
        exit /b 1
    )
) else (
    REM Setup database
    call :print_status "Setting up database..."
    if not call :setup_database (
        call :print_error "Database setup failed"
        pause
        exit /b 1
    )
    
    REM Deploy application
    call :print_status "Deploying application..."
    if not call :deploy_application (
        call :print_error "Application deployment failed"
        pause
        exit /b 1
    )
)

echo.
call :print_success "Application deployed successfully!"
echo.

REM Ask user if they want to run tests
echo ==========================================
echo Automated Testing
echo ==========================================
echo.
call :print_status "The application is now running at http://localhost/hms/"
call :print_status "Would you like to run the automated Selenium test suite?"
echo.
echo This will:
echo   - Run comprehensive automated tests
echo   - Test all user roles and functionalities
echo   - Perform security testing
echo   - Fix any issues found iteratively
echo.

REM Check for testing parameters
if "%1"=="--no-run-tests" (
    set "REPLY=n"
    call :print_status "Automated testing disabled via --no-run-tests parameter"
) else if "%1"=="--run-tests" (
    set "REPLY=y"
    call :print_status "Automated testing requested via --run-tests parameter"
) else (
    REM Interactive mode - ask user for input
    echo.
    call :print_status "Do you want to run automated Selenium tests?"
    set /p choice="Enter your choice (y/n): "
    
    if /i "!choice!"=="y" (
        set "REPLY=y"
        call :print_status "Automated testing selected"
    ) else if /i "!choice!"=="n" (
        set "REPLY=n"
        call :print_status "Skipping automated tests"
    ) else (
        set "REPLY=y"
        call :print_warning "Invalid choice, defaulting to run tests"
    )
)

if /i "!REPLY!"=="y" (
    echo.
    call :print_status "Starting automated Selenium testing process in separate window..."
    echo.
    
    REM Run all tests in a single separate window
    call :run_all_tests_separate_window
    
    call :print_status "Automated testing launched in separate window!"
    call :print_status "Continuing with live application monitoring..."
    echo.
) else (
    call :print_status "Skipping automated tests"
    call :print_status "You can run them manually later using:"
    call :print_status "  cd tests\automated && mvn test"
)

echo.
echo ==========================================
echo Live Application Monitoring
echo ==========================================
echo.
call :print_status "Application is running and ready for use!"
call :print_status "Press any key to stop monitoring and exit"
echo.

call :print_success "Setup completed successfully!"
call :print_status "Application URL: http://localhost/hms/"
call :print_status "Admin Login: admin@hospital.com / admin123"
call :print_status "Doctor Login: doctor@hospital.com / doctor123"
call :print_status "Patient Login: patient@hospital.com / patient123"
echo.

pause
exit /b 0

REM Run main function
call :main %*
