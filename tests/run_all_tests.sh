#!/bin/bash

# Comprehensive Test Suite Runner for HMS
# This script runs both manual and automated tests

echo "=== Hospital Management System - Comprehensive Test Suite ==="
echo ""

# Check if HMS application is running
echo "Checking HMS application status..."
if ! curl -s http://localhost:8080 &> /dev/null; then
    echo "❌ HMS application is not running on localhost:8080"
    echo "Please start the application first:"
    echo "  cd /Users/princearyavkantan/Projects/hmsm-php"
    echo "  ./deploy.sh"
    exit 1
fi
echo "✅ HMS application is running"

echo ""
echo "=== Starting Automated Test Suite ==="

# Run automated tests
cd automated
if [ -f "run_tests.sh" ]; then
    echo "Running automated Selenium tests..."
    ./run_tests.sh all
    AUTOMATED_EXIT_CODE=$?
else
    echo "❌ Automated test script not found"
    AUTOMATED_EXIT_CODE=1
fi

cd ..

echo ""
echo "=== Test Results Summary ==="

if [ $AUTOMATED_EXIT_CODE -eq 0 ]; then
    echo "✅ Automated tests completed successfully"
else
    echo "❌ Automated tests failed or had issues"
fi

echo ""
echo "=== Manual Test Instructions ==="
echo "Please refer to the manual test suite documentation:"
echo "  📁 tests/manual/README.md"
echo "  📁 tests/manual/authentication_tests.md"
echo "  📁 tests/manual/admin_tests.md"
echo "  📁 tests/manual/security_tests.md"
echo ""
echo "Manual test execution steps:"
echo "1. Open browser and navigate to http://localhost:8080"
echo "2. Follow the test cases in the manual test documentation"
echo "3. Document any issues found"
echo "4. Report bugs with detailed steps and screenshots"

echo ""
echo "=== Test Reports ==="
echo "Automated test reports:"
echo "  📊 TestNG: tests/automated/target/surefire-reports/"
echo "  📊 Allure: tests/automated/target/site/allure-maven/index.html"
echo ""
echo "Manual test reports:"
echo "  📝 Use the test result template in tests/manual/README.md"

echo ""
echo "=== Next Steps ==="
echo "1. Review automated test results"
echo "2. Execute manual test cases"
echo "3. Fix any issues found"
echo "4. Re-run tests to verify fixes"
echo "5. Generate final test report"

echo ""
echo "Test suite execution completed!"
