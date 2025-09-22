# Patient Module Tests

## Test Cases

### TC-PATIENT-001: Patient Dashboard Access
**Objective**: Verify patient can access dashboard and see personal information
**Steps**:
1. Login as patient
2. Verify dashboard loads
3. Check personal information displayed
4. Verify upcoming appointments shown
**Expected**: Dashboard shows personal info and appointments
**Priority**: High

### TC-PATIENT-002: View Medical Records
**Objective**: Verify patient can view their medical records
**Steps**:
1. Login as patient
2. Navigate to medical records
3. View past diagnoses
4. Check treatment history
5. Review prescriptions
**Expected**: Medical records displayed correctly
**Priority**: High

### TC-PATIENT-003: Book New Appointment
**Objective**: Verify patient can book new appointment
**Steps**:
1. Login as patient
2. Click "Book Appointment"
3. Select doctor from list
4. Choose available date and time
5. Add appointment reason
6. Confirm booking
**Expected**: Appointment booked successfully
**Priority**: High

### TC-PATIENT-004: View Appointment History
**Objective**: Verify patient can view appointment history
**Steps**:
1. Login as patient
2. Navigate to appointments
3. View past appointments
4. Check appointment status
5. View appointment details
**Expected**: Complete appointment history displayed
**Priority**: High

### TC-PATIENT-005: Reschedule Appointment
**Objective**: Verify patient can reschedule existing appointment
**Steps**:
1. Login as patient
2. Select upcoming appointment
3. Click "Reschedule"
4. Choose new date and time
5. Confirm changes
**Expected**: Appointment rescheduled successfully
**Priority**: High

### TC-PATIENT-006: Cancel Appointment
**Objective**: Verify patient can cancel appointment
**Steps**:
1. Login as patient
2. Select upcoming appointment
3. Click "Cancel"
4. Provide cancellation reason
5. Confirm cancellation
**Expected**: Appointment cancelled successfully
**Priority**: High

### TC-PATIENT-007: Update Personal Information
**Objective**: Verify patient can update personal information
**Steps**:
1. Login as patient
2. Navigate to profile
3. Update contact information
4. Change address
5. Update emergency contact
6. Save changes
**Expected**: Personal information updated
**Priority**: High

### TC-PATIENT-008: View Billing Information
**Objective**: Verify patient can view billing and payment information
**Steps**:
1. Login as patient
2. Navigate to billing
3. View outstanding bills
4. Check payment history
5. View payment receipts
**Expected**: Billing information displayed correctly
**Priority**: High

### TC-PATIENT-009: Download Medical Reports
**Objective**: Verify patient can download their medical reports
**Steps**:
1. Login as patient
2. Navigate to medical records
3. Select report to download
4. Click download button
5. Verify file downloads
**Expected**: Medical report downloaded successfully
**Priority**: Medium

### TC-PATIENT-010: Access Denied for Admin/Doctor Functions
**Objective**: Verify patient cannot access admin or doctor functions
**Steps**:
1. Login as patient
2. Try to access admin/dashboard.php
3. Try to access doctor/dashboard.php
4. Try to access admin/patients.php
**Expected**: All unauthorized pages redirect to login
**Priority**: High
