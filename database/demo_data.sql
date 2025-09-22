-- Demo data for Hospital Management System
-- This file contains sample data for testing purposes

USE hospital_management;

-- Insert demo users (admin user is already in schema.sql)
INSERT INTO users (name, email, password, role) VALUES
('Dr. John Smith', 'doctor@hospital.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'doctor'),
('Nurse Sarah Johnson', 'nurse@hospital.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'nurse'),
('Receptionist Mike Wilson', 'receptionist@hospital.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'receptionist'),
('Patient Alice Brown', 'patient@hospital.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'patient'),
('Patient Bob Davis', 'bob@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'patient');

-- Insert demo patients
INSERT INTO patients (patient_id, user_id, name, date_of_birth, gender, contact_number, email, address, emergency_contact, emergency_contact_name, blood_group, medical_history, allergies) VALUES
('PAT2024001', 4, 'Alice Brown', '1985-03-15', 'female', '555-0101', 'patient@hospital.com', '123 Main St, City, State', '555-0102', 'John Brown', 'A+', 'Hypertension, Diabetes Type 2', 'Penicillin, Shellfish'),
('PAT2024002', 5, 'Bob Davis', '1978-07-22', 'male', '555-0201', 'bob@example.com', '456 Oak Ave, City, State', '555-0202', 'Jane Davis', 'O+', 'None', 'None'),
('PAT2024003', NULL, 'Carol Wilson', '1992-11-08', 'female', '555-0301', 'carol@example.com', '789 Pine St, City, State', '555-0302', 'Tom Wilson', 'B+', 'Asthma', 'Dust, Pollen'),
('PAT2024004', NULL, 'David Miller', '1965-12-03', 'male', '555-0401', 'david@example.com', '321 Elm St, City, State', '555-0402', 'Lisa Miller', 'AB-', 'Heart Disease, High Cholesterol', 'None'),
('PAT2024005', NULL, 'Emma Taylor', '1998-05-18', 'female', '555-0501', 'emma@example.com', '654 Maple Dr, City, State', '555-0502', 'Robert Taylor', 'O-', 'None', 'Latex');

-- Insert demo doctors
INSERT INTO doctors (doctor_id, user_id, name, specialization, department_id, qualification, experience_years, consultation_fee, availability_days, start_time, end_time, contact_number, email) VALUES
('DOC2024001', 2, 'Dr. John Smith', 'Cardiology', 1, 'MD, PhD in Cardiology', 15, 150.00, 'monday,tuesday,wednesday,thursday,friday', '09:00:00', '17:00:00', '555-1001', 'doctor@hospital.com'),
('DOC2024002', NULL, 'Dr. Sarah Johnson', 'Neurology', 2, 'MD, Neurology Specialist', 12, 180.00, 'monday,wednesday,friday', '08:00:00', '16:00:00', '555-1002', 'sarah.johnson@hospital.com'),
('DOC2024003', NULL, 'Dr. Michael Brown', 'Orthopedics', 3, 'MD, Orthopedic Surgery', 20, 200.00, 'tuesday,thursday,saturday', '10:00:00', '18:00:00', '555-1003', 'michael.brown@hospital.com'),
('DOC2024004', NULL, 'Dr. Lisa Davis', 'Pediatrics', 4, 'MD, Pediatric Specialist', 8, 120.00, 'monday,tuesday,wednesday,thursday,friday', '08:30:00', '16:30:00', '555-1004', 'lisa.davis@hospital.com'),
('DOC2024005', NULL, 'Dr. Robert Wilson', 'General Medicine', 9, 'MD, Internal Medicine', 25, 100.00, 'monday,tuesday,wednesday,thursday,friday,saturday', '07:00:00', '19:00:00', '555-1005', 'robert.wilson@hospital.com');

-- Insert demo appointments
INSERT INTO appointments (appointment_id, patient_id, doctor_id, appointment_date, appointment_time, status, reason, notes, created_by) VALUES
('APT20241201001', 'PAT2024001', 'DOC2024001', '2024-12-15', '10:00:00', 'scheduled', 'Regular checkup', 'Patient has hypertension, needs blood pressure monitoring', 1),
('APT20241201002', 'PAT2024002', 'DOC2024005', '2024-12-16', '14:30:00', 'scheduled', 'General consultation', 'Patient complaining of fatigue', 1),
('APT20241201003', 'PAT2024003', 'DOC2024004', '2024-12-17', '09:15:00', 'scheduled', 'Pediatric checkup', 'Routine checkup for 2-year-old', 1),
('APT20241201004', 'PAT2024004', 'DOC2024001', '2024-12-18', '11:00:00', 'scheduled', 'Cardiology consultation', 'Follow-up for heart condition', 1),
('APT20241201005', 'PAT2024005', 'DOC2024003', '2024-12-19', '15:45:00', 'scheduled', 'Orthopedic consultation', 'Knee pain evaluation', 1);

-- Insert demo medical records
INSERT INTO medical_records (patient_id, doctor_id, appointment_id, diagnosis, symptoms, prescription, lab_tests, vital_signs, notes, follow_up_date) VALUES
('PAT2024001', 'DOC2024001', 'APT20241201001', 'Hypertension, Well-controlled', 'None currently', 'Continue current medication', 'Blood pressure monitoring', '{"bp_systolic": 120, "bp_diastolic": 80, "heart_rate": 72, "temperature": 98.6}', 'Patient responding well to treatment', '2025-01-15'),
('PAT2024002', 'DOC2024005', 'APT20241201002', 'Iron deficiency anemia', 'Fatigue, weakness, pale skin', 'Iron supplements, Vitamin C', 'Complete Blood Count, Iron studies', '{"bp_systolic": 110, "bp_diastolic": 70, "heart_rate": 85, "temperature": 98.4}', 'Patient needs dietary changes', '2024-12-30'),
('PAT2024003', 'DOC2024004', 'APT20241201003', 'Healthy child', 'None', 'None', 'None', '{"heart_rate": 120, "temperature": 98.2, "weight": "15.5 kg", "height": "85 cm"}', 'Child is developing normally', '2025-03-17'),
('PAT2024004', 'DOC2024001', 'APT20241201004', 'Coronary artery disease, Stable', 'Chest discomfort occasionally', 'Aspirin, Statin, Beta-blocker', 'Echocardiogram, Stress test', '{"bp_systolic": 130, "bp_diastolic": 85, "heart_rate": 68, "temperature": 98.5}', 'Patient stable, continue current treatment', '2025-01-18'),
('PAT2024005', 'DOC2024003', 'APT20241201005', 'Patellofemoral pain syndrome', 'Knee pain, especially when climbing stairs', 'Physical therapy, NSAIDs', 'X-ray of knee', '{"bp_systolic": 115, "bp_diastolic": 75, "heart_rate": 78, "temperature": 98.3}', 'Patient needs physical therapy', '2025-01-05');

-- Insert demo billing records
INSERT INTO billing (bill_id, patient_id, appointment_id, consultation_fee, medicine_cost, lab_test_cost, other_charges, total_amount, paid_amount, balance_amount, payment_status, payment_method, payment_date) VALUES
('BILL20241201001', 'PAT2024001', 'APT20241201001', 150.00, 25.50, 50.00, 0.00, 225.50, 225.50, 0.00, 'paid', 'card', '2024-12-01 10:30:00'),
('BILL20241201002', 'PAT2024002', 'APT20241201002', 100.00, 15.75, 75.00, 0.00, 190.75, 100.00, 90.75, 'partial', 'cash', '2024-12-01 15:00:00'),
('BILL20241201003', 'PAT2024003', 'APT20241201003', 120.00, 0.00, 0.00, 0.00, 120.00, 0.00, 120.00, 'pending', NULL, NULL),
('BILL20241201004', 'PAT2024004', 'APT20241201004', 150.00, 45.25, 120.00, 0.00, 315.25, 315.25, 0.00, 'paid', 'upi', '2024-12-01 12:15:00'),
('BILL20241201005', 'PAT2024005', 'APT20241201005', 200.00, 30.00, 80.00, 0.00, 310.00, 0.00, 310.00, 'pending', NULL, NULL);

-- Insert demo payments
INSERT INTO payments (bill_id, amount, payment_method, transaction_id, payment_date, notes, created_by) VALUES
('BILL20241201001', 225.50, 'card', 'TXN001234567', '2024-12-01 10:30:00', 'Payment via credit card', 1),
('BILL20241201002', 100.00, 'cash', 'CASH001', '2024-12-01 15:00:00', 'Partial payment in cash', 1),
('BILL20241201004', 315.25, 'upi', 'UPI987654321', '2024-12-01 12:15:00', 'Payment via UPI', 1);

-- Insert demo prescriptions
INSERT INTO prescriptions (medical_record_id, medicine_id, dosage, frequency, duration, quantity, instructions) VALUES
(1, 1, '500mg', 'Twice daily', '30 days', 60, 'Take with food'),
(1, 4, '20mg', 'Once daily', '30 days', 30, 'Take before breakfast'),
(2, 2, '250mg', 'Three times daily', '14 days', 42, 'Take with plenty of water'),
(4, 1, '500mg', 'As needed', '7 days', 14, 'Take for pain relief'),
(5, 3, '400mg', 'Twice daily', '10 days', 20, 'Take with food to avoid stomach upset');

-- Update system settings with demo data
UPDATE system_settings SET setting_value = 'City General Hospital - Demo' WHERE setting_key = 'hospital_name';
UPDATE system_settings SET setting_value = '123 Medical Street, Health City, HC 12345' WHERE setting_key = 'hospital_address';
UPDATE system_settings SET setting_value = '+1-555-123-4567' WHERE setting_key = 'hospital_phone';
UPDATE system_settings SET setting_value = 'info@citygeneralhospital.com' WHERE setting_key = 'hospital_email';
