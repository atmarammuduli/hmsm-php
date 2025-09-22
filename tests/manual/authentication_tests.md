# Authentication Tests

## Test Cases

### TC-AUTH-001: Valid Admin Login
**Objective**: Verify admin can login with correct credentials
**Steps**:
1. Navigate to http://localhost:8080
2. Enter email: admin@hospital.com
3. Enter password: admin123
4. Click Login button
**Expected**: Redirected to admin dashboard
**Priority**: High

### TC-AUTH-002: Valid Doctor Login
**Objective**: Verify doctor can login with correct credentials
**Steps**:
1. Navigate to http://localhost:8080
2. Enter email: doctor@hospital.com
3. Enter password: doctor123
4. Click Login button
**Expected**: Redirected to doctor dashboard
**Priority**: High

### TC-AUTH-003: Valid Patient Login
**Objective**: Verify patient can login with correct credentials
**Steps**:
1. Navigate to http://localhost:8080
2. Enter email: patient@hospital.com
3. Enter password: patient123
4. Click Login button
**Expected**: Redirected to patient dashboard
**Priority**: High

### TC-AUTH-004: Invalid Credentials
**Objective**: Verify system rejects invalid credentials
**Steps**:
1. Navigate to http://localhost:8080
2. Enter email: invalid@test.com
3. Enter password: wrongpassword
4. Click Login button
**Expected**: Error message displayed, stay on login page
**Priority**: High

### TC-AUTH-005: Empty Fields
**Objective**: Verify validation for empty fields
**Steps**:
1. Navigate to http://localhost:8080
2. Leave email field empty
3. Leave password field empty
4. Click Login button
**Expected**: Validation error messages displayed
**Priority**: Medium

### TC-AUTH-006: SQL Injection Attempt
**Objective**: Verify system prevents SQL injection
**Steps**:
1. Navigate to http://localhost:8080
2. Enter email: admin@hospital.com' OR '1'='1
3. Enter password: admin123
4. Click Login button
**Expected**: Login fails, no database error
**Priority**: High

### TC-AUTH-007: XSS Attempt
**Objective**: Verify system prevents XSS attacks
**Steps**:
1. Navigate to http://localhost:8080
2. Enter email: <script>alert('xss')</script>
3. Enter password: admin123
4. Click Login button
**Expected**: Input sanitized, no script execution
**Priority**: High

### TC-AUTH-008: Logout Functionality
**Objective**: Verify logout works correctly
**Steps**:
1. Login as admin
2. Click logout button
3. Try to access admin dashboard
**Expected**: Redirected to login page
**Priority**: High

### TC-AUTH-009: Session Timeout
**Objective**: Verify session handling
**Steps**:
1. Login as admin
2. Wait for extended period
3. Try to access admin dashboard
**Expected**: Session maintained or proper timeout handling
**Priority**: Medium

### TC-AUTH-010: Password Visibility
**Objective**: Verify password field behavior
**Steps**:
1. Navigate to login page
2. Enter password
3. Check password field type
**Expected**: Password field is type="password"
**Priority**: Low
