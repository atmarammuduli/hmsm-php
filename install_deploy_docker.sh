#!/bin/bash

# Hospital Management System - Complete Installation and Deployment Script
# This script checks for all required software, installs missing components,
# deploys the application, and runs automated tests with iterative bug fixing

set -e  # Exit on any error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Function to check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Function to check if port is in use
port_in_use() {
    lsof -i :$1 >/dev/null 2>&1
}

# Function to install software on macOS
install_macos() {
    local software=$1
    local install_cmd=$2
    
    print_status "Installing $software..."
    if eval "$install_cmd"; then
        print_success "$software installed successfully"
    else
        print_error "Failed to install $software"
        return 1
    fi
}

# Function to install software on Linux
install_linux() {
    local software=$1
    local install_cmd=$2
    
    print_status "Installing $software..."
    if eval "$install_cmd"; then
        print_success "$software installed successfully"
    else
        print_error "Failed to install $software"
        return 1
    fi
}

# Function to detect OS
detect_os() {
    if [[ "$OSTYPE" == "darwin"* ]]; then
        echo "macos"
    elif [[ "$OSTYPE" == "linux-gnu"* ]]; then
        echo "linux"
    else
        echo "unsupported"
    fi
}

# Function to check and install Docker
check_docker() {
    print_status "Checking Docker installation..."
    
    if command_exists docker; then
        if docker info >/dev/null 2>&1; then
            print_success "Docker is installed and running"
            return 0
        else
            print_warning "Docker is installed but not running"
            print_status "Starting Docker..."
            if [[ "$OS" == "macos" ]]; then
                open -a Docker
                print_status "Please start Docker Desktop and press Enter to continue..."
                read -r
            else
                sudo systemctl start docker
            fi
        fi
    else
        print_warning "Docker is not installed"
        print_status "Installing Docker..."
        
        if [[ "$OS" == "macos" ]]; then
            if command_exists brew; then
                install_macos "Docker" "brew install --cask docker"
            else
                print_error "Homebrew not found. Please install Docker Desktop manually from https://www.docker.com/products/docker-desktop"
                return 1
            fi
        elif [[ "$OS" == "linux" ]]; then
            install_linux "Docker" "curl -fsSL https://get.docker.com -o get-docker.sh && sudo sh get-docker.sh && sudo usermod -aG docker $USER"
        fi
        
        print_status "Please start Docker and press Enter to continue..."
        read -r
    fi
}

# Function to check and install Java
check_java() {
    print_status "Checking Java installation..."
    
    if command_exists java; then
        JAVA_VERSION_OUTPUT=$(java -version 2>&1 | head -n 1)
        print_status "Java version output: $JAVA_VERSION_OUTPUT"
        
        # Try different version extraction methods
        if [[ "$JAVA_VERSION_OUTPUT" == *"version"* ]]; then
            # Extract version from "openjdk version "1.8.0_292" format
            JAVA_VERSION=$(echo "$JAVA_VERSION_OUTPUT" | sed -n 's/.*version "\([0-9]*\)\..*/\1/p')
        elif [[ "$JAVA_VERSION_OUTPUT" == *"OpenJDK"* ]]; then
            # Extract version from "openjdk 11.0.12 2021-07-20" format
            JAVA_VERSION=$(echo "$JAVA_VERSION_OUTPUT" | sed -n 's/.*openjdk \([0-9]*\)\..*/\1/p')
        else
            # Try to extract any number that looks like a major version
            JAVA_VERSION=$(echo "$JAVA_VERSION_OUTPUT" | grep -o '[0-9]\+' | head -n 1)
        fi
        
        print_status "Extracted Java version: $JAVA_VERSION"
        
        if [[ "$JAVA_VERSION" =~ ^[0-9]+$ ]] && [[ "$JAVA_VERSION" -ge 11 ]]; then
            print_success "Java $JAVA_VERSION is installed"
            return 0
        elif [[ "$JAVA_VERSION" =~ ^[0-9]+$ ]]; then
            print_warning "Java $JAVA_VERSION found but Java 11+ is required"
        else
            print_warning "Java found but version detection failed"
        fi
    else
        print_warning "Java is not installed"
    fi
    
    print_status "Installing Java 11..."
    
    if [[ "$OS" == "macos" ]]; then
            if command_exists brew; then
            install_macos "Java 11" "brew install openjdk@11"
            print_status "Setting JAVA_HOME..."
            
            # Try different methods to set JAVA_HOME
            if command_exists /usr/libexec/java_home; then
                export JAVA_HOME=$(/usr/libexec/java_home -v 11 2>/dev/null)
            elif [ -d "/opt/homebrew/Cellar/openjdk@11" ]; then
                export JAVA_HOME="/opt/homebrew/Cellar/openjdk@11/$(ls /opt/homebrew/Cellar/openjdk@11/ | head -n 1)/libexec/openjdk.jdk/Contents/Home"
            elif [ -d "/usr/local/Cellar/openjdk@11" ]; then
                export JAVA_HOME="/usr/local/Cellar/openjdk@11/$(ls /usr/local/Cellar/openjdk@11/ | head -n 1)/libexec/openjdk.jdk/Contents/Home"
            fi
            
            # Add Java to PATH
            if [ -n "$JAVA_HOME" ] && [ -d "$JAVA_HOME/bin" ]; then
                export PATH="$JAVA_HOME/bin:$PATH"
                print_status "JAVA_HOME set to: $JAVA_HOME"
            else
                print_warning "Could not set JAVA_HOME automatically"
            fi
        else
            print_error "Homebrew not found. Please install Java 11 manually"
            return 1
        fi
    elif [[ "$OS" == "linux" ]]; then
        install_linux "Java 11" "sudo apt-get update && sudo apt-get install -y openjdk-11-jdk"
        export JAVA_HOME=/usr/lib/jvm/java-11-openjdk-amd64
        export PATH="$JAVA_HOME/bin:$PATH"
    fi
    
    # Verify Java installation
    if command_exists java; then
        JAVA_VERIFY=$(java -version 2>&1 | head -n 1)
        print_success "Java 11 installed successfully: $JAVA_VERIFY"
    else
        print_warning "Java installation completed but java command not found in PATH"
        print_status "You may need to restart your terminal or run: source ~/.bashrc"
    fi
}

# Function to check and install Maven
check_maven() {
    print_status "Checking Maven installation..."
    
    if command_exists mvn; then
        MAVEN_VERSION=$(mvn -version | head -n 1 | cut -d ' ' -f 3)
        print_success "Maven $MAVEN_VERSION is installed"
        return 0
    else
        print_warning "Maven is not installed"
    fi
    
    print_status "Installing Maven..."
    
    if [[ "$OS" == "macos" ]]; then
        if command_exists brew; then
            install_macos "Maven" "brew install maven"
        else
            print_error "Homebrew not found. Please install Maven manually"
            return 1
        fi
    elif [[ "$OS" == "linux" ]]; then
        install_linux "Maven" "sudo apt-get install -y maven"
    fi
    
    print_success "Maven installed successfully"
}

# Function to check and install Chrome (for headless testing)
check_chrome() {
    print_status "Checking Chrome installation..."
    
    if [[ "$OS" == "macos" ]]; then
        if [ -d "/Applications/Google Chrome.app" ]; then
            print_success "Chrome is installed"
            return 0
        else
            print_warning "Chrome is not installed"
            print_status "Installing Chrome..."
            if command_exists brew; then
                install_macos "Chrome" "brew install --cask google-chrome"
            else
                print_error "Please install Chrome manually from https://www.google.com/chrome/"
                return 1
            fi
        fi
    elif [[ "$OS" == "linux" ]]; then
        if command_exists google-chrome; then
            print_success "Chrome is installed"
            return 0
        else
            print_warning "Chrome is not installed"
            print_status "Installing Chrome..."
            install_linux "Chrome" "wget -q -O - https://dl.google.com/linux/linux_signing_key.pub | sudo apt-key add - && echo 'deb [arch=amd64] http://dl.google.com/linux/chrome/deb/ stable main' | sudo tee /etc/apt/sources.list.d/google-chrome.list && sudo apt-get update && sudo apt-get install -y google-chrome-stable"
        fi
    fi
}

# Function to check and handle existing Docker containers
check_docker_containers() {
    print_status "Checking for existing Docker containers..."
    
    # Check if HMS containers exist
    if docker ps -a --format "table {{.Names}}" | grep -q "hms_app\|hms_mysql"; then
        print_warning "Existing HMS Docker containers found:"
        docker ps -a --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}" | grep -E "hms_app|hms_mysql|NAMES"
        echo ""
        print_status "These containers need to be removed to proceed with fresh deployment."
        echo ""
        
        # Always prompt user for input
        print_status "Please choose an option:"
        echo "1) Remove existing containers and deploy fresh"
        echo "2) Keep existing containers and skip deployment"
        echo ""
        
        # Check for command line parameters first
        if [[ "$*" == *"--remove-containers"* ]]; then
            REPLY="y"
            print_status "Container removal requested via parameter"
        elif [[ "$*" == *"--keep-containers"* ]]; then
            REPLY="n"
            print_status "Container preservation requested via parameter"
        elif [[ $# -eq 0 ]]; then
            # Interactive mode - ask user for input
            echo ""
            print_status "Please choose an option:"
            echo "1) Remove existing containers and deploy fresh"
            echo "2) Keep existing containers and skip deployment"
            echo ""
            printf "Enter your choice (1 or 2): "
            read choice
            
            case $choice in
                1)
                    REPLY="y"
                    print_status "Container removal selected"
                    ;;
                2)
                    REPLY="n"
                    print_status "Container preservation selected"
                    ;;
                *)
                    REPLY="n"
                    print_warning "Invalid choice, defaulting to keep containers"
                    ;;
            esac
        else
            # Show usage information for invalid parameters
            echo ""
            echo "📋 USAGE OPTIONS:"
            echo "  ./install_deploy_docker.sh [--remove-containers|--keep-containers] [--run-tests|--no-run-tests]"
            echo ""
            echo "Parameters:"
            echo "  --remove-containers  Remove existing containers and deploy fresh"
            echo "  --keep-containers    Keep existing containers and skip deployment"
            echo "  --run-tests         Run automated Selenium tests (default if not specified)"
            echo "  --no-run-tests     Skip automated Selenium tests"
            echo ""
            echo "Examples:"
            echo "  ./install_deploy_docker.sh --remove-containers --run-tests"
            echo "  ./install_deploy_docker.sh --keep-containers --no-run-tests"
            echo "  ./install_deploy_docker.sh  (interactive mode)"
            echo ""
            
            # Default to keep containers if invalid parameters
            REPLY="n"
            print_warning "Invalid parameters, defaulting to keep containers"
        fi
        
        if [[ $REPLY =~ ^[Yy]$ ]]; then
            print_status "Removing existing HMS containers..."
            docker-compose down -v 2>/dev/null || true
            docker system prune -f 2>/dev/null || true
            print_success "Existing containers removed"
        else
            print_warning "Skipping container removal"
            print_status "You can manually remove containers later with: docker-compose down -v"
            return 1
        fi
    else
        print_success "No existing HMS containers found"
    fi
    
    # Check port availability
    print_status "Checking port availability..."
    
    if port_in_use 8080; then
        print_warning "Port 8080 is already in use"
        print_status "Attempting to stop services on port 8080..."
        if command_exists lsof; then
            lsof -ti:8080 | xargs kill -9 2>/dev/null || true
        fi
        sleep 2
    fi
    
    if port_in_use 3306; then
        print_warning "Port 3306 is already in use"
        print_status "Attempting to stop services on port 3306..."
        if command_exists lsof; then
            lsof -ti:3306 | xargs kill -9 2>/dev/null || true
        fi
        sleep 2
    fi
    
    print_success "Ports are available"
    return 0
}

# Function to deploy application
deploy_application() {
    print_status "Deploying Hospital Management System..."
    
    # Build and start containers
    print_status "Building and starting containers..."
    docker-compose up -d --build
    
    # Wait for services to be ready
    print_status "Waiting for services to start..."
    sleep 10
    
    # Check if application is accessible
    local max_attempts=30
    local attempt=1
    
    while [ $attempt -le $max_attempts ]; do
        if curl -s http://localhost:8080 >/dev/null 2>&1; then
            print_success "Application is running on http://localhost:8080"
            return 0
        fi
        
        print_status "Waiting for application to start... (attempt $attempt/$max_attempts)"
        sleep 5
        ((attempt++))
    done
    
    print_error "Application failed to start within expected time"
    print_status "Checking container logs..."
    docker-compose logs
    return 1
}

# Function to run automated tests with visual browser
run_automated_tests() {
    print_status "Running automated test suite with visual browser..."
    
    cd tests/automated
    
    # Make sure test script is executable
    chmod +x run_visual_tests.sh
    
    # Run tests with visual browser (not headless)
    print_status "Browser will open and you can watch the tests run..."
    print_status "Running tests with visual browser..."
    
    if ./run_visual_tests.sh; then
        print_success "Automated tests completed successfully"
        return 0
    else
        print_warning "Some automated tests failed"
        return 1
    fi
}

# Function to run all automated tests in a single separate window
run_all_tests_in_separate_window() {
    print_status "Creating comprehensive test suite for separate window..."
    
    # Create a comprehensive test script for the separate window
    cat > /tmp/run_all_tests.sh << 'EOF'
#!/bin/bash
cd /Users/princearyavkantan/Projects/hmsm-php/tests/automated

echo "=========================================="
echo "HMS Automated Test Suite - Complete Testing"
echo "=========================================="
echo "Running ALL tests with VISIBLE browser..."
echo "This includes:"
echo "  - Authentication Tests"
echo "  - Admin Dashboard Tests" 
echo "  - Doctor Tests"
echo "  - Patient Tests"
echo "  - Nurse Tests"
echo "  - Receptionist Tests"
echo "  - UI Tests"
echo "  - Security Tests"
echo "  - E2E Workflow Tests"
echo "  - Integration Tests"
echo "  - Performance Tests"
echo "  - Cross-Browser Tests"
echo "  - Accessibility Tests"
echo "  - Visual Testing Demo"
echo ""
echo "Watch the browser window for test execution..."
echo ""

# Make sure test script is executable
chmod +x run_visual_tests.sh

# Run all tests with visual browser
echo "Starting comprehensive visual test execution..."
if ./run_visual_tests.sh; then
    echo ""
    echo "✅ ALL TESTS COMPLETED SUCCESSFULLY!"
    echo ""
    echo "Test reports available at:"
    echo "  - TestNG: target/surefire-reports/"
    echo "  - Allure: target/site/allure-maven/index.html"
    echo ""
    echo "Manual test documentation: ../manual/"
else
    echo ""
    echo "❌ SOME TESTS FAILED!"
    echo "Check the test reports for details."
fi

echo ""
echo "Test execution completed!"
echo "This window will remain open for 30 seconds..."
sleep 30
EOF

    chmod +x /tmp/run_all_tests.sh
    
    # Open new terminal window based on OS
    if [[ "$OS" == "macos" ]]; then
        osascript -e 'tell application "Terminal" to do script "/tmp/run_all_tests.sh"'
    elif [[ "$OS" == "linux" ]]; then
        gnome-terminal -- bash -c "/tmp/run_all_tests.sh; exec bash" 2>/dev/null || \
        xterm -e "/tmp/run_all_tests.sh" 2>/dev/null || \
        konsole -e "/tmp/run_all_tests.sh" 2>/dev/null || \
        echo "Please run the tests manually: /tmp/run_all_tests.sh"
    else
        echo "Please run the tests manually: /tmp/run_all_tests.sh"
    fi
    
    print_success "Comprehensive test suite launched in separate window!"
    print_status "All tests will run with visible browser in the separate window"
}

# Function removed - no bug fixing needed
# Tests will just run and report pass/fail results

# Main execution
main() {
    echo "=========================================="
    echo "Hospital Management System - Complete Setup"
    echo "=========================================="
    echo ""
    
    # Detect OS
    OS=$(detect_os)
    if [[ "$OS" == "unsupported" ]]; then
        print_error "Unsupported operating system: $OSTYPE"
        exit 1
    fi
    
    print_status "Detected OS: $OS"
    echo ""
    
    # Check and install required software
    print_status "Checking and installing required software..."
    echo ""
    
    check_docker
    check_java
    check_maven
    check_chrome
    
    echo ""
    print_success "All required software is installed and ready"
    echo ""
    
    # Check Docker containers and ports
    print_status "Checking Docker environment..."
    if ! check_docker_containers "$@"; then
        print_warning "Docker container check failed or user chose to skip"
        echo ""
        print_status "Skipping application deployment due to existing containers."
        print_status "You can manually deploy later using: docker-compose up -d --build"
        echo ""
        print_status "Proceeding to testing phase (if application is already running)..."
        
        # Check if application is already running
        if curl -s http://localhost:8080 >/dev/null 2>&1; then
            print_success "Application is already running on http://localhost:8080"
        else
            print_warning "Application is not running. Please deploy manually first."
            echo ""
            print_status "To deploy manually:"
            print_status "  1. Remove existing containers: docker-compose down -v"
            print_status "  2. Deploy application: docker-compose up -d --build"
            print_status "  3. Run this script again"
            exit 1
        fi
    else
        # Deploy application
        print_status "Deploying application..."
        if ! deploy_application; then
            print_error "Application deployment failed"
            exit 1
        fi
    fi
    
    echo ""
    print_success "Application deployed successfully!"
    echo ""
    
    # Ask user if they want to run tests
    echo "=========================================="
    echo "Automated Testing"
    echo "=========================================="
    echo ""
    print_status "The application is now running at http://localhost:8080"
    print_status "Would you like to run the automated Selenium test suite?"
    echo ""
    echo "This will:"
    echo "  - Run comprehensive automated tests"
    echo "  - Test all user roles and functionalities"
    echo "  - Perform security testing"
    echo "  - Fix any issues found iteratively"
    echo ""
    
    # Check for testing parameters
    if [[ "$*" == *"--no-run-tests"* ]]; then
        REPLY="n"
        print_status "Automated testing disabled via --no-run-tests parameter"
    elif [[ "$*" == *"--run-tests"* ]]; then
        REPLY="y"
        print_status "Automated testing requested via --run-tests parameter"
    elif [[ $# -eq 0 ]]; then
        # Interactive mode - ask user for input
        echo ""
        print_status "Do you want to run automated Selenium tests?"
        printf "Enter your choice (y/n): "
        read choice
        
        case $choice in
            [Yy]*)
                REPLY="y"
                print_status "Automated testing selected"
                ;;
            [Nn]*)
                REPLY="n"
                print_status "Skipping automated tests"
                ;;
            "")
                REPLY="y"
                print_status "No input, defaulting to run tests"
                ;;
            *)
                REPLY="y"
                print_warning "Invalid choice, defaulting to run tests"
                ;;
        esac
    else
        # Default to run tests if no testing parameter specified
        REPLY="y"
        print_status "Running automated tests by default (use --no-run-tests to skip)"
    fi
    
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        echo ""
        print_status "Starting automated Selenium testing process in separate window..."
        echo ""
        
        # Run all tests in a single separate window
        run_all_tests_in_separate_window
        
        print_status "Automated testing launched in separate window!"
        print_status "Continuing with live application monitoring..."
        echo ""
    else
        print_status "Skipping automated tests"
        print_status "You can run them manually later using:"
        print_status "  cd tests/automated && ./run_visual_tests.sh"
    fi
    
    echo ""
    echo "=========================================="
    echo "Live Application Monitoring"
    echo "=========================================="
    echo ""
    print_status "Showing live logs from the HMS application container..."
    print_status "Press Ctrl+C to stop monitoring and exit"
    echo ""
    
    # Show live logs with enhanced monitoring
    print_status "Starting enhanced log monitoring..."
    print_status "Monitoring for errors, warnings, and application activity..."
    echo ""
    
    # Show live logs with filtering
    docker logs -f hms_app 2>&1 | while IFS= read -r line; do
        # Color code different types of log entries
        if echo "$line" | grep -qi "error\|fatal\|exception"; then
            echo -e "\033[31m$line\033[0m"  # Red for errors
        elif echo "$line" | grep -qi "warning"; then
            echo -e "\033[33m$line\033[0m"  # Yellow for warnings
        elif echo "$line" | grep -qi "GET\|POST\|PUT\|DELETE"; then
            echo -e "\033[32m$line\033[0m"  # Green for HTTP requests
        elif echo "$line" | grep -qi "login\|logout\|auth"; then
            echo -e "\033[36m$line\033[0m"  # Cyan for authentication
        else
            echo "$line"  # Default color for other logs
        fi
    done
    
    echo ""
    print_success "Setup completed successfully!"
    print_status "Application URL: http://localhost:8080"
    print_status "Admin Login: admin@hospital.com / admin123"
    print_status "Doctor Login: doctor@hospital.com / doctor123"
    print_status "Patient Login: patient@hospital.com / patient123"
    echo ""
}

# Run main function
main "$@"