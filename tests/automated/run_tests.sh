#!/bin/bash

# HMS Selenium Test Suite Execution Script

echo "=== Hospital Management System - Automated Test Suite ==="
echo "Starting test execution..."

# Check if Maven is installed
if ! command -v mvn &> /dev/null; then
    echo "Error: Maven is not installed. Please install Maven first."
    echo "Installation instructions:"
    echo "  macOS: brew install maven"
    echo "  Ubuntu: sudo apt-get install maven"
    echo "  Windows: Download from https://maven.apache.org/download.cgi"
    exit 1
fi

# Check if Java is installed
if ! command -v java &> /dev/null; then
    echo "Error: Java is not installed. Please install Java 11 or higher."
    echo "Installation instructions:"
    echo "  macOS: brew install openjdk@11"
    echo "  Ubuntu: sudo apt-get install openjdk-11-jdk"
    echo "  Windows: Download from https://adoptium.net/"
    exit 1
fi

# Check if Docker is running (for the HMS application)
if ! docker info &> /dev/null; then
    echo "Error: Docker is not running. Please start Docker first."
    exit 1
fi

# Check if HMS application is running
if ! curl -s http://localhost:8080 &> /dev/null; then
    echo "Error: HMS application is not running on localhost:8080"
    echo "Please start the application using: cd /Users/princearyavkantan/Projects/hmsm-php && ./deploy.sh"
    exit 1
fi

echo "Prerequisites check passed!"
echo ""

# Create reports directory
mkdir -p reports

# Parse command line arguments
HEADLESS=true
TEST_TYPE="all"

# Parse arguments
while [[ $# -gt 0 ]]; do
    case $1 in
        --headless=false)
            HEADLESS=false
            shift
            ;;
        --headless=true)
            HEADLESS=true
            shift
            ;;
        smoke|regression|security|ui|all)
            TEST_TYPE="$1"
            shift
            ;;
        *)
            echo "Unknown parameter: $1"
            shift
            ;;
    esac
done

# Set Maven properties based on headless setting
if [ "$HEADLESS" = "false" ]; then
    echo "Running tests with VISIBLE browser (not headless)..."
    MAVEN_OPTS="-Dheadless=false"
else
    echo "Running tests in HEADLESS mode..."
    MAVEN_OPTS="-Dheadless=true"
fi

# Run tests based on parameter
case "$TEST_TYPE" in
    "smoke")
        echo "Running Smoke Tests..."
        mvn test -Dtest=AuthenticationTests,AdminTests -DsuiteXmlFile=src/test/resources/smoke-tests.xml $MAVEN_OPTS
        ;;
    "regression")
        echo "Running Regression Tests..."
        mvn test $MAVEN_OPTS
        ;;
    "security")
        echo "Running Security Tests..."
        mvn test -Dtest=SecurityTests $MAVEN_OPTS
        ;;
    "ui")
        echo "Running UI Tests..."
        mvn test -Dtest=UITests $MAVEN_OPTS
        ;;
    "all")
        echo "Running All Tests..."
        mvn test $MAVEN_OPTS
        ;;
    *)
        echo "Running All Tests (default)..."
        mvn test $MAVEN_OPTS
        ;;
esac

# Generate Allure report
echo ""
echo "Generating Allure report..."
mvn allure:report

echo ""
echo "Test execution completed!"
echo "Reports available in: target/site/allure-maven/index.html"
echo "Screenshots available in: reports/screenshots/"
