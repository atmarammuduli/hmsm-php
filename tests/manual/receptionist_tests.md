# Receptionist Module Tests

## Test Cases

### TC-RECEPTIONIST-001: Receptionist Dashboard Access
**Objective**: Verify receptionist can access dashboard and see daily tasks
**Steps**:
1. Login as receptionist
2. Verify dashboard loads
3. Check today's appointments
4. Verify patient check-ins
**Expected**: Dashboard shows daily tasks and appointments
**Priority**: High

### TC-RECEPTIONIST-002: Patient Check-in
**Objective**: Verify receptionist can check in patients
**Steps**:
1. Login as receptionist
2. Navigate to appointments
3. Find patient appointment
4. Click "Check-in"
5. Verify check-in time recorded
6. Update appointment status
**Expected**: Patient checked in successfully
**Priority**: High

### TC-RECEPTIONIST-003: Book New Appointment
**Objective**: Verify receptionist can book appointments for patients
**Steps**:
1. Login as receptionist
2. Click "Book Appointment"
3. Select patient (or create new)
4. Choose doctor
5. Select date and time
6. Add appointment notes
7. Confirm booking
**Expected**: Appointment booked successfully
**Priority**: High

### TC-RECEPTIONIST-004: Reschedule Appointment
**Objective**: Verify receptionist can reschedule appointments
**Steps**:
1. Login as receptionist
2. Find existing appointment
3. Click "Reschedule"
4. Select new date and time
5. Add reschedule reason
6. Confirm changes
**Expected**: Appointment rescheduled successfully
**Priority**: High

### TC-RECEPTIONIST-005: Cancel Appointment
**Objective**: Verify receptionist can cancel appointments
**Steps**:
1. Login as receptionist
2. Find existing appointment
3. Click "Cancel"
4. Add cancellation reason
5. Confirm cancellation
6. Notify patient if needed
**Expected**: Appointment cancelled successfully
**Priority**: High

### TC-RECEPTIONIST-006: Generate Bill
**Objective**: Verify receptionist can generate bills for patients
**Steps**:
1. Login as receptionist
2. Select patient
3. Click "Generate Bill"
4. Add services:
   - Consultation fee
   - Lab tests
   - Medications
5. Calculate total
6. Generate bill
**Expected**: Bill generated successfully
**Priority**: High

### TC-RECEPTIONIST-007: Process Payment
**Objective**: Verify receptionist can process payments
**Steps**:
1. Login as receptionist
2. Select patient with outstanding bill
3. Click "Process Payment"
4. Enter payment amount
5. Select payment method
6. Record payment
7. Generate receipt
**Expected**: Payment processed successfully
**Priority**: High

### TC-RECEPTIONIST-008: View Payment History
**Objective**: Verify receptionist can view patient payment history
**Steps**:
1. Login as receptionist
2. Select patient
3. Navigate to payment history
4. View past payments
5. Check outstanding balances
6. View payment receipts
**Expected**: Payment history displayed correctly
**Priority**: High

### TC-RECEPTIONIST-009: Print Appointment Slip
**Objective**: Verify receptionist can print appointment slips
**Steps**:
1. Login as receptionist
2. Select appointment
3. Click "Print Slip"
4. Verify appointment details
5. Print or save as PDF
**Expected**: Appointment slip printed successfully
**Priority**: Medium

### TC-RECEPTIONIST-010: Send Appointment Reminders
**Objective**: Verify receptionist can send appointment reminders
**Steps**:
1. Login as receptionist
2. Navigate to appointments
3. Select upcoming appointments
4. Click "Send Reminders"
5. Choose reminder method (SMS/Email)
6. Send reminders
**Expected**: Appointment reminders sent successfully
**Priority**: Medium

### TC-RECEPTIONIST-011: Access Denied for Admin Functions
**Objective**: Verify receptionist cannot access admin-only functions
**Steps**:
1. Login as receptionist
2. Try to access admin/dashboard.php
3. Try to access admin/doctors.php
4. Try to access admin/medical_records.php
**Expected**: All admin pages redirect to login
**Priority**: High
