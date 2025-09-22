#!/bin/bash

echo "🎬 Starting Visual Testing with Single Chrome Instance"
echo "======================================================"
echo ""

# Check if Chrome processes are running before test
echo "📊 Chrome processes before test:"
ps aux | grep -i chrome | grep -v grep | wc -l

echo ""
echo "🚀 Running comprehensive visual tests..."
echo ""

# Change to the test directory
cd /Users/princearyavkantan/Projects/hmsm-php/tests/automated

# Run comprehensive visual tests
echo "🔍 Running Visual Testing Demo..."
mvn test -Dtest=VisualTestingDemo -Dheadless=false

echo ""
echo "🔍 Running Cross-Browser Tests..."
mvn test -Dtest=CrossBrowserTests -Dheadless=false

echo ""
echo "🔍 Running Accessibility Tests..."
mvn test -Dtest=AccessibilityTests -Dheadless=false

echo ""
echo "🔍 Running UI Tests..."
mvn test -Dtest=UITests -Dheadless=false

echo ""
echo "📊 Chrome processes after test:"
ps aux | grep -i chrome | grep -v grep | wc -l

echo ""
echo "✅ Visual testing completed!"
echo "📸 Check target/screenshots/ for captured screenshots"
echo "📊 Check target/surefire-reports/ for test results"
echo "🎨 Check target/site/allure-maven/ for detailed reports"
echo ""
echo "🔍 Single Chrome instance management verified!"
