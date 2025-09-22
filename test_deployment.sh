#!/bin/bash

# Hospital Management System - Deployment Test Script
# This script tests the deployed application

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
APP_URL="http://localhost:8080"
MYSQL_HOST="localhost"
MYSQL_PORT="3306"
MYSQL_USER="hms_user"
MYSQL_PASS="hms_password"
MYSQL_DB="hospital_management"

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

# Function to test HTTP endpoint
test_http_endpoint() {
    local url=$1
    local expected_status=$2
    local description=$3
    
    print_status "Testing $description..."
    
    if command_exists curl; then
        response=$(curl -s -o /dev/null -w "%{http_code}" "$url")
        if [ "$response" = "$expected_status" ]; then
            print_success "$description - HTTP $response"
            return 0
        else
            print_error "$description - Expected HTTP $expected_status, got HTTP $response"
            return 1
        fi
    else
        print_warning "curl not found, skipping HTTP test"
        return 1
    fi
}

# Function to test database connection
test_database_connection() {
    print_status "Testing database connection..."
    
    if command_exists mysql; then
        if mysql -h "$MYSQL_HOST" -P "$MYSQL_PORT" -u "$MYSQL_USER" -p"$MYSQL_PASS" -e "SELECT 1;" "$MYSQL_DB" >/dev/null 2>&1; then
            print_success "Database connection successful"
            return 0
        else
            print_error "Database connection failed"
            return 1
        fi
    else
        print_warning "mysql client not found, skipping database test"
        return 1
    fi
}

# Function to test Docker containers
test_docker_containers() {
    print_status "Testing Docker containers..."
    
    if command_exists docker; then
        # Check if containers are running
        if docker ps --format "table {{.Names}}\t{{.Status}}" | grep -q "hms_app.*Up"; then
            print_success "Application container is running"
        else
            print_error "Application container is not running"
            return 1
        fi
        
        if docker ps --format "table {{.Names}}\t{{.Status}}" | grep -q "hms_mysql.*Up"; then
            print_success "MySQL container is running"
        else
            print_error "MySQL container is not running"
            return 1
        fi
        
        return 0
    else
        print_warning "Docker not found, skipping container test"
        return 1
    fi
}

# Function to test application functionality
test_application_functionality() {
    print_status "Testing application functionality..."
    
    # Test main page
    if test_http_endpoint "$APP_URL" "302" "Main page redirect"; then
        print_success "Main page redirects correctly to login"
    fi
    
    # Test login page
    if test_http_endpoint "$APP_URL/login.php" "200" "Login page"; then
        print_success "Login page loads correctly"
    fi
    
    # Test admin dashboard (should redirect to login)
    if test_http_endpoint "$APP_URL/admin/dashboard.php" "302" "Admin dashboard redirect"; then
        print_success "Admin dashboard redirects correctly to login"
    fi
    
    return 0
}

# Function to show container logs
show_container_logs() {
    print_status "Showing container logs..."
    
    if command_exists docker; then
        echo "=== Application Container Logs ==="
        docker logs hms_app --tail 20
        echo ""
        echo "=== MySQL Container Logs ==="
        docker logs hms_mysql --tail 20
    else
        print_warning "Docker not found, cannot show logs"
    fi
}

# Function to run comprehensive test
run_comprehensive_test() {
    print_status "Running comprehensive deployment test..."
    echo "=============================================="
    
    local test_results=()
    
    # Test Docker containers
    if test_docker_containers; then
        test_results+=("Docker containers: ✓")
    else
        test_results+=("Docker containers: ✗")
    fi
    
    # Test database connection
    if test_database_connection; then
        test_results+=("Database connection: ✓")
    else
        test_results+=("Database connection: ✗")
    fi
    
    # Test HTTP endpoints
    if test_application_functionality; then
        test_results+=("Application functionality: ✓")
    else
        test_results+=("Application functionality: ✗")
    fi
    
    echo ""
    print_status "Test Results:"
    echo "=============="
    for result in "${test_results[@]}"; do
        echo "  $result"
    done
    
    # Check if all tests passed
    local failed_tests=$(echo "${test_results[@]}" | grep -c "✗" || true)
    if [ "$failed_tests" -eq 0 ]; then
        print_success "All tests passed! Deployment is working correctly."
        return 0
    else
        print_error "$failed_tests test(s) failed. Please check the logs and configuration."
        return 1
    fi
}

# Function to show help
show_help() {
    echo "Hospital Management System - Deployment Test Script"
    echo "=================================================="
    echo ""
    echo "Usage: $0 [OPTION]"
    echo ""
    echo "Options:"
    echo "  test       Run comprehensive test (default)"
    echo "  http       Test HTTP endpoints only"
    echo "  database   Test database connection only"
    echo "  containers Test Docker containers only"
    echo "  logs       Show container logs"
    echo "  help       Show this help message"
    echo ""
    echo "Examples:"
    echo "  $0                # Run comprehensive test"
    echo "  $0 test           # Run comprehensive test"
    echo "  $0 http           # Test HTTP endpoints"
    echo "  $0 database       # Test database connection"
    echo "  $0 logs           # Show container logs"
}

# Main script logic
main() {
    local action=${1:-test}
    
    case $action in
        test)
            run_comprehensive_test
            ;;
        http)
            test_application_functionality
            ;;
        database)
            test_database_connection
            ;;
        containers)
            test_docker_containers
            ;;
        logs)
            show_container_logs
            ;;
        help|--help|-h)
            show_help
            ;;
        *)
            print_error "Unknown option: $action"
            show_help
            exit 1
            ;;
    esac
}

# Run main function with all arguments
main "$@"
