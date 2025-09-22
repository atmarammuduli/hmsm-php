# Admin Module Tests

## Test Cases

### TC-ADMIN-001: Admin Dashboard Access
**Objective**: Verify admin can access dashboard
**Steps**:
1. Login as admin
2. Verify dashboard loads
3. Check statistics cards display
**Expected**: Dashboard shows patient, doctor, appointment, and revenue statistics
**Priority**: High

### TC-ADMIN-002: Patient Management - Add Patient
**Objective**: Verify admin can add new patient
**Steps**:
1. Login as admin
2. Navigate to Patients page
3. Click "Add New Patient"
4. Fill form with valid data:
   - Name: Test Patient
   - Email: test@example.com
   - Contact: 555-0123
   - DOB: 1990-01-01
   - Gender: Male
   - Address: 123 Test St
5. Click Save
**Expected**: Patient added successfully, appears in list
**Priority**: High

### TC-ADMIN-003: Patient Management - Search Patient
**Objective**: Verify patient search functionality
**Steps**:
1. Login as admin
2. Navigate to Patients page
3. Enter search term in search box
4. Press Enter or click search
**Expected**: Filtered results displayed
**Priority**: Medium

### TC-ADMIN-004: Patient Management - Edit Patient
**Objective**: Verify admin can edit patient details
**Steps**:
1. Login as admin
2. Navigate to Patients page
3. Click Edit button on existing patient
4. Modify patient details
5. Click Save
**Expected**: Changes saved and reflected in list
**Priority**: High

### TC-ADMIN-005: Patient Management - Delete Patient
**Objective**: Verify admin can delete patient
**Steps**:
1. Login as admin
2. Navigate to Patients page
3. Click Delete button on patient
4. Confirm deletion
**Expected**: Patient removed from list
**Priority**: High

### TC-ADMIN-006: Doctor Management - Add Doctor
**Objective**: Verify admin can add new doctor
**Steps**:
1. Login as admin
2. Navigate to Doctors page
3. Click "Add New Doctor"
4. Fill form with valid data:
   - Name: Dr. Test Doctor
   - Email: doctortest@example.com
   - Specialization: Cardiology
   - Contact: 555-0456
   - Experience: 5 years
5. Click Save
**Expected**: Doctor added successfully
**Priority**: High

### TC-ADMIN-007: Appointment Management - Book Appointment
**Objective**: Verify admin can book appointment
**Steps**:
1. Login as admin
2. Navigate to Appointments page
3. Click "Book Appointment"
4. Fill form:
   - Patient: Select existing patient
   - Doctor: Select existing doctor
   - Date: Future date
   - Time: Available time slot
5. Click Save
**Expected**: Appointment booked successfully
**Priority**: High

### TC-ADMIN-008: Medical Records - Add Record
**Objective**: Verify admin can add medical record
**Steps**:
1. Login as admin
2. Navigate to Medical Records page
3. Click "Add Medical Record"
4. Fill form:
   - Patient: Select patient
   - Doctor: Select doctor
   - Diagnosis: Test diagnosis
   - Prescription: Test prescription
5. Click Save
**Expected**: Medical record added successfully
**Priority**: High

### TC-ADMIN-009: Billing Management - Generate Bill
**Objective**: Verify admin can generate bill
**Steps**:
1. Login as admin
2. Navigate to Billing page
3. Click "Generate Bill"
4. Fill form:
   - Patient: Select patient
   - Services: Add consultation fee
   - Amount: Enter amount
5. Click Save
**Expected**: Bill generated successfully
**Priority**: High

### TC-ADMIN-010: Pharmacy Management - Add Medicine
**Objective**: Verify admin can add medicine
**Steps**:
1. Login as admin
2. Navigate to Pharmacy page
3. Click "Add Medicine"
4. Fill form:
   - Name: Test Medicine
   - Description: Test description
   - Price: 10.00
   - Stock: 100
5. Click Save
**Expected**: Medicine added successfully
**Priority**: High

### TC-ADMIN-011: Reports Generation
**Objective**: Verify admin can generate reports
**Steps**:
1. Login as admin
2. Navigate to Reports page
3. Select report type: Overview
4. Set date range
5. Click Generate Report
**Expected**: Report generated with data
**Priority**: Medium

### TC-ADMIN-012: Role-Based Access Control
**Objective**: Verify admin-only pages are protected
**Steps**:
1. Login as doctor
2. Try to access admin/patients.php
3. Try to access admin/dashboard.php
**Expected**: Redirected to login page
**Priority**: High

### TC-ADMIN-013: Form Validation
**Objective**: Verify form validation works
**Steps**:
1. Login as admin
2. Navigate to Add Patient form
3. Submit form with empty required fields
**Expected**: Validation errors displayed
**Priority**: Medium

### TC-ADMIN-014: Data Export
**Objective**: Verify data can be exported
**Steps**:
1. Login as admin
2. Navigate to Reports page
3. Generate report
4. Click Export button
**Expected**: Report exported (PDF/Excel)
**Priority**: Low
