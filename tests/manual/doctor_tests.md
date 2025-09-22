# Doctor Module Tests

## Test Cases

### TC-DOCTOR-001: Doctor Dashboard Access
**Objective**: Verify doctor can access dashboard and see assigned patients
**Steps**:
1. Login as doctor
2. Verify dashboard loads
3. Check patient list displays
4. Verify upcoming appointments shown
**Expected**: Dashboard shows assigned patients and appointments
**Priority**: High

### TC-DOCTOR-002: Patient Search and Filter
**Objective**: Verify doctor can search and filter patients
**Steps**:
1. Login as doctor
2. Navigate to patients page
3. Use search box to find specific patient
4. Apply filters (status, department, etc.)
**Expected**: Search and filters work correctly
**Priority**: High

### TC-DOCTOR-003: View Patient Medical History
**Objective**: Verify doctor can view complete patient medical history
**Steps**:
1. Login as doctor
2. Select a patient from list
3. Click on medical history
4. Review past diagnoses, treatments, prescriptions
**Expected**: Complete medical history displayed
**Priority**: High

### TC-DOCTOR-004: Create Medical Record
**Objective**: Verify doctor can create new medical record
**Steps**:
1. Login as doctor
2. Select patient
3. Click "Add Medical Record"
4. Fill form:
   - Diagnosis: Common cold
   - Symptoms: Fever, cough
   - Treatment: Rest, medication
   - Prescription: Add medicines
5. Save record
**Expected**: Medical record created successfully
**Priority**: High

### TC-DOCTOR-005: Update Patient Information
**Objective**: Verify doctor can update patient information
**Steps**:
1. Login as doctor
2. Select patient
3. Click "Edit Patient"
4. Update contact information
5. Add medical notes
6. Save changes
**Expected**: Patient information updated
**Priority**: High

### TC-DOCTOR-006: Prescription Management
**Objective**: Verify doctor can create and manage prescriptions
**Steps**:
1. Login as doctor
2. Select patient
3. Create new prescription
4. Add medicines with dosages
5. Set prescription duration
6. Save prescription
**Expected**: Prescription created and saved
**Priority**: High

### TC-DOCTOR-007: Appointment Management
**Objective**: Verify doctor can view and manage appointments
**Steps**:
1. Login as doctor
2. Navigate to appointments
3. View today's appointments
4. Update appointment status
5. Add appointment notes
**Expected**: Appointments managed successfully
**Priority**: High

### TC-DOCTOR-008: Schedule Follow-up
**Objective**: Verify doctor can schedule follow-up appointments
**Steps**:
1. Login as doctor
2. Select patient
3. Click "Schedule Follow-up"
4. Set date and time
5. Add notes
6. Save appointment
**Expected**: Follow-up appointment scheduled
**Priority**: Medium

### TC-DOCTOR-009: Generate Medical Report
**Objective**: Verify doctor can generate patient medical reports
**Steps**:
1. Login as doctor
2. Select patient
3. Click "Generate Report"
4. Select report type
5. Set date range
6. Generate and download report
**Expected**: Medical report generated successfully
**Priority**: Medium

### TC-DOCTOR-010: Access Denied for Admin Functions
**Objective**: Verify doctor cannot access admin-only functions
**Steps**:
1. Login as doctor
2. Try to access admin/patients.php
3. Try to access admin/billing.php
4. Try to access admin/reports.php
**Expected**: All admin pages redirect to login
**Priority**: High
