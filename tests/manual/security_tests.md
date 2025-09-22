# Security Tests

## Test Cases

### TC-SEC-001: SQL Injection Prevention
**Objective**: Verify system prevents SQL injection attacks
**Steps**:
1. Login as admin
2. In patient search, enter: '; DROP TABLE patients; --
3. Submit search
**Expected**: No database error, search handled safely
**Priority**: Critical

### TC-SEC-002: XSS Prevention
**Objective**: Verify system prevents XSS attacks
**Steps**:
1. Login as admin
2. In patient name field, enter: <script>alert('XSS')</script>
3. Submit form
**Expected**: Script tags escaped, no alert displayed
**Priority**: Critical

### TC-SEC-003: CSRF Protection
**Objective**: Verify CSRF protection (if implemented)
**Steps**:
1. Login as admin
2. Check forms for CSRF tokens
3. Try to submit form without token
**Expected**: CSRF tokens present or proper error handling
**Priority**: High

### TC-SEC-004: Session Security
**Objective**: Verify session security
**Steps**:
1. Login as admin
2. Copy session cookie
3. Open new browser/incognito
4. Use copied session cookie
**Expected**: Session invalid or properly handled
**Priority**: High

### TC-SEC-005: File Upload Security
**Objective**: Verify file upload restrictions
**Steps**:
1. Login as admin
2. Try to upload executable file
3. Try to upload large file
**Expected**: File type/size restrictions enforced
**Priority**: High

### TC-SEC-006: Directory Traversal
**Objective**: Verify directory traversal prevention
**Steps**:
1. Try to access: /admin/patients.php?file=../../../etc/passwd
2. Try to access: /admin/patients.php?path=../../config/database.php
**Expected**: 404 or proper error, no file access
**Priority**: High

### TC-SEC-007: Input Length Validation
**Objective**: Verify input length limits
**Steps**:
1. Login as admin
2. Enter very long text in name field (1000+ characters)
3. Submit form
**Expected**: Length validation or truncation
**Priority**: Medium

### TC-SEC-008: Authentication Bypass
**Objective**: Verify authentication cannot be bypassed
**Steps**:
1. Try to access admin pages without login
2. Try to access with invalid session
3. Try to access with expired session
**Expected**: All redirect to login page
**Priority**: Critical

### TC-SEC-009: Role Escalation
**Objective**: Verify users cannot escalate privileges
**Steps**:
1. Login as patient
2. Try to access admin functions via URL manipulation
3. Try to modify user role in profile
**Expected**: Access denied, role unchanged
**Priority**: Critical

### TC-SEC-010: Information Disclosure
**Objective**: Verify sensitive information not exposed
**Steps**:
1. Check page source for passwords, keys, tokens
2. Check error messages for system information
3. Check response headers for sensitive data
**Expected**: No sensitive information exposed
**Priority**: High

### TC-SEC-011: HTTPS Enforcement
**Objective**: Verify secure communication (if HTTPS enabled)
**Steps**:
1. Try to access via HTTP
2. Check for HTTPS redirect
3. Verify SSL certificate
**Expected**: HTTPS enforced or proper handling
**Priority**: Medium

### TC-SEC-012: Password Security
**Objective**: Verify password handling security
**Steps**:
1. Check password field type
2. Verify passwords not logged
3. Check password hashing
**Expected**: Passwords properly secured
**Priority**: High

### TC-SEC-013: Error Handling
**Objective**: Verify errors don't expose system information
**Steps**:
1. Trigger various errors
2. Check error messages
3. Check logs for sensitive data
**Expected**: Generic error messages, no system details
**Priority**: Medium

### TC-SEC-014: Rate Limiting
**Objective**: Verify protection against brute force
**Steps**:
1. Try multiple failed login attempts
2. Check for account lockout
3. Check for rate limiting
**Expected**: Brute force protection active
**Priority**: Medium
