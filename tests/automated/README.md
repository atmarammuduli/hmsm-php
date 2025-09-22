# HMS Automated Test Suite

## Overview
This automated test suite uses Selenium WebDriver with Java and TestNG to test the Hospital Management System (HMS) application.

## Prerequisites
- Java 11 or higher
- Maven 3.6 or higher
- Chrome browser (for headless testing)
- Docker (for running the HMS application)

## Test Structure
```
src/test/java/com/hms/tests/
├── pages/           # Page Object Model classes
├── testcases/       # Test case classes
└── utils/           # Utility classes and base test

src/test/resources/
└── testng.xml       # TestNG configuration
```

## Test Categories

### 1. Authentication Tests (`AuthenticationTests.java`)
- Valid login for all user roles (Admin, Doctor, Patient)
- Invalid credentials handling
- SQL injection prevention
- XSS attack prevention
- Logout functionality

### 2. Admin Module Tests (`AdminTests.java`)
- Dashboard access and statistics
- Patient management (CRUD operations)
- Navigation to all admin modules
- Form validation
- Role-based access control

### 3. Doctor Module Tests (`DoctorTests.java`)
- Doctor login and dashboard access
- Patient information access
- Appointment management
- Medical records access
- Admin access restriction

### 4. Patient Module Tests (`PatientTests.java`)
- Patient login and dashboard access
- Appointment booking
- Medical records viewing
- Profile management
- Role-based access restrictions

### 5. Security Tests (`SecurityTests.java`)
- SQL injection prevention
- XSS attack prevention
- Authentication bypass attempts
- Role escalation prevention
- Input validation
- Session security

### 6. UI Tests (`UITests.java`)
- Page loading and responsiveness
- Navigation functionality
- Form validation UI
- Error message display
- Performance testing
- Browser compatibility

## Running Tests

### Quick Start
```bash
# Make sure HMS application is running
cd /Users/princearyavkantan/Projects/hmsm-php
./deploy.sh

# Run all tests
cd tests/automated
./run_tests.sh

# Run specific test categories
./run_tests.sh smoke      # Smoke tests only
./run_tests.sh security   # Security tests only
./run_tests.sh ui         # UI tests only
./run_tests.sh regression # Full regression suite
```

### Manual Execution
```bash
# Run all tests
mvn test

# Run specific test class
mvn test -Dtest=AuthenticationTests

# Run with specific browser
mvn test -Dbrowser=chrome

# Run with parallel execution
mvn test -DthreadCount=3
```

## Test Configuration

### Browser Support
- Chrome (default, headless)
- Firefox
- Edge

### Test Data
- Admin: admin@hospital.com / admin123
- Doctor: doctor@hospital.com / doctor123
- Patient: patient@hospital.com / patient123

### Reports
- TestNG HTML reports: `target/surefire-reports/`
- Allure reports: `target/site/allure-maven/index.html`
- Screenshots: `reports/screenshots/`

## Continuous Integration

### GitHub Actions Example
```yaml
name: HMS Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v2
    - name: Set up JDK 11
      uses: actions/setup-java@v2
      with:
        java-version: '11'
    - name: Install Maven
      run: mvn -version
    - name: Run tests
      run: cd tests/automated && mvn test
```

## Troubleshooting

### Common Issues

1. **ChromeDriver not found**
   - WebDriverManager handles this automatically
   - Ensure Chrome browser is installed

2. **Application not accessible**
   - Verify HMS application is running on localhost:8080
   - Check Docker containers are up: `docker ps`

3. **Tests failing intermittently**
   - Increase wait times in BaseTest
   - Check for timing issues in page loads

4. **Permission denied on run_tests.sh**
   - Run: `chmod +x run_tests.sh`

### Debug Mode
```bash
# Run tests with debug output
mvn test -X

# Run single test with debug
mvn test -Dtest=AuthenticationTests#testValidAdminLogin -X
```

## Contributing

### Adding New Tests
1. Create new test class in `testcases/` package
2. Extend `BaseTest` class
3. Use Page Object Model for UI interactions
4. Add proper TestNG annotations and Allure descriptions
5. Update `testng.xml` if needed

### Page Object Model
```java
public class NewPage {
    @FindBy(id = "element-id")
    private WebElement element;
    
    public NewPage(WebDriver driver) {
        PageFactory.initElements(driver, this);
    }
    
    public void performAction() {
        element.click();
    }
}
```

## Test Maintenance

### Regular Updates
- Update test data when application changes
- Maintain page objects when UI changes
- Review and update test assertions
- Monitor test execution times

### Best Practices
- Use explicit waits instead of Thread.sleep()
- Keep tests independent and isolated
- Use meaningful test descriptions
- Take screenshots on test failures
- Clean up test data after execution
