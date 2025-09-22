# Nurse Module Tests

## Test Cases

### TC-NURSE-001: Nurse Dashboard Access
**Objective**: Verify nurse can access dashboard and see assigned patients
**Steps**:
1. Login as nurse
2. Verify dashboard loads
3. Check assigned patients list
4. Verify patient care tasks
**Expected**: Dashboard shows assigned patients and care tasks
**Priority**: High

### TC-NURSE-002: View Patient Vital Signs
**Objective**: Verify nurse can view patient vital signs
**Steps**:
1. Login as nurse
2. Select patient from list
3. Navigate to vital signs
4. View current vital signs
5. Check vital signs history
**Expected**: Vital signs displayed correctly
**Priority**: High

### TC-NURSE-003: Record Vital Signs
**Objective**: Verify nurse can record new vital signs
**Steps**:
1. Login as nurse
2. Select patient
3. Click "Record Vital Signs"
4. Enter values:
   - Blood pressure: 120/80
   - Heart rate: 72
   - Temperature: 98.6°F
   - Respiratory rate: 16
5. Save vital signs
**Expected**: Vital signs recorded successfully
**Priority**: High

### TC-NURSE-004: Update Patient Status
**Objective**: Verify nurse can update patient status
**Steps**:
1. Login as nurse
2. Select patient
3. Click "Update Status"
4. Select new status (Stable, Critical, etc.)
5. Add status notes
6. Save changes
**Expected**: Patient status updated
**Priority**: High

### TC-NURSE-005: Add Patient Notes
**Objective**: Verify nurse can add nursing notes
**Steps**:
1. Login as nurse
2. Select patient
3. Click "Add Notes"
4. Enter nursing observations
5. Add care instructions
6. Save notes
**Expected**: Nursing notes added successfully
**Priority**: High

### TC-NURSE-006: Medication Administration
**Objective**: Verify nurse can record medication administration
**Steps**:
1. Login as nurse
2. Select patient
3. Navigate to medications
4. Select prescribed medication
5. Record administration time
6. Add notes about patient response
7. Mark as administered
**Expected**: Medication administration recorded
**Priority**: High

### TC-NURSE-007: View Patient Care Plan
**Objective**: Verify nurse can view patient care plan
**Steps**:
1. Login as nurse
2. Select patient
3. Navigate to care plan
4. Review care instructions
5. Check medication schedule
6. View special requirements
**Expected**: Care plan displayed correctly
**Priority**: High

### TC-NURSE-008: Update Care Plan
**Objective**: Verify nurse can update patient care plan
**Steps**:
1. Login as nurse
2. Select patient
3. Navigate to care plan
4. Add new care instructions
5. Update medication schedule
6. Add special requirements
7. Save changes
**Expected**: Care plan updated successfully
**Priority**: Medium

### TC-NURSE-009: Generate Nursing Report
**Objective**: Verify nurse can generate nursing shift report
**Steps**:
1. Login as nurse
2. Navigate to reports
3. Select "Nursing Shift Report"
4. Set shift time period
5. Generate report
6. Review patient summaries
**Expected**: Nursing report generated successfully
**Priority**: Medium

### TC-NURSE-010: Access Denied for Admin Functions
**Objective**: Verify nurse cannot access admin-only functions
**Steps**:
1. Login as nurse
2. Try to access admin/dashboard.php
3. Try to access admin/billing.php
4. Try to access admin/reports.php
**Expected**: All admin pages redirect to login
**Priority**: High
