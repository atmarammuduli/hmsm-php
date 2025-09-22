# Hospital Management System - Manual Test Suite

## Overview
This manual test suite provides comprehensive testing procedures for the Hospital Management System (HMS). It covers all user roles, functionalities, and edge cases.

## Test Environment
- **Application URL**: http://localhost:8080
- **Browser**: Chrome, Firefox, Safari (latest versions)
- **Test Data**: Pre-loaded demo data in database

## Test Credentials
- **Admin**: admin@hospital.com / admin123
- **Doctor**: doctor@hospital.com / doctor123
- **Nurse**: nurse@hospital.com / nurse123
- **Receptionist**: receptionist@hospital.com / receptionist123
- **Patient**: patient@hospital.com / patient123

## Test Categories
1. [Authentication Tests](authentication_tests.md)
2. [Admin Module Tests](admin_tests.md)
3. [Doctor Module Tests](doctor_tests.md)
4. [Patient Module Tests](patient_tests.md)
5. [Nurse Module Tests](nurse_tests.md)
6. [Receptionist Module Tests](receptionist_tests.md)
7. [Security Tests](security_tests.md)
8. [UI/UX Tests](ui_ux_tests.md)
9. [Performance Tests](performance_tests.md)
10. [Integration Tests](integration_tests.md)
11. [End-to-End Workflow Tests](e2e_workflow_tests.md)

## Test Execution Guidelines
1. Execute tests in order
2. Document all findings
3. Take screenshots of issues
4. Report bugs with detailed steps
5. Verify fixes before marking as complete

## Test Results Template
- **Test ID**: Unique identifier
- **Test Case**: Description
- **Expected Result**: What should happen
- **Actual Result**: What actually happened
- **Status**: PASS/FAIL/BLOCKED
- **Screenshot**: Path to screenshot
- **Notes**: Additional observations
