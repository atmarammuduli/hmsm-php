<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is patient
if (!isLoggedIn() || !hasRole('patient')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Patient Dashboard';

$pdo = getDB();

// Get patient information
$stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$patient = $stmt->fetch();

if (!$patient) {
    setFlashMessage('error', 'Patient profile not found. Please contact administrator.');
    redirect('../login.php');
}

// Get upcoming appointments
$stmt = $pdo->prepare("
    SELECT a.*, d.name as doctor_name, d.specialization
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    WHERE a.patient_id = ? AND a.appointment_date >= CURDATE() AND a.status != 'cancelled'
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
    LIMIT 5
");
$stmt->execute([$patient['patient_id']]);
$upcoming_appointments = $stmt->fetchAll();

// Get recent appointments
$stmt = $pdo->prepare("
    SELECT a.*, d.name as doctor_name, d.specialization
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    WHERE a.patient_id = ? AND a.appointment_date < CURDATE()
    ORDER BY a.appointment_date DESC
    LIMIT 5
");
$stmt->execute([$patient['patient_id']]);
$recent_appointments = $stmt->fetchAll();

// Get recent medical records
$stmt = $pdo->prepare("
    SELECT mr.*, d.name as doctor_name, d.specialization
    FROM medical_records mr 
    JOIN doctors d ON mr.doctor_id = d.doctor_id 
    WHERE mr.patient_id = ?
    ORDER BY mr.created_at DESC
    LIMIT 5
");
$stmt->execute([$patient['patient_id']]);
$recent_records = $stmt->fetchAll();

// Get billing information
$stmt = $pdo->prepare("
    SELECT b.*, 
           (SELECT COUNT(*) FROM payments WHERE bill_id = b.bill_id) as payment_count
    FROM billing b 
    WHERE b.patient_id = ?
    ORDER BY b.created_at DESC
    LIMIT 5
");
$stmt->execute([$patient['patient_id']]);
$recent_bills = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_appointments,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN appointment_date >= CURDATE() THEN 1 ELSE 0 END) as upcoming
    FROM appointments 
    WHERE patient_id = ?
");
$stmt->execute([$patient['patient_id']]);
$stats = $stmt->fetch();

// Get total outstanding balance
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(balance_amount), 0) as outstanding_balance
    FROM billing 
    WHERE patient_id = ? AND payment_status != 'paid'
");
$stmt->execute([$patient['patient_id']]);
$outstanding_balance = $stmt->fetchColumn();
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">Welcome, <?php echo htmlspecialchars($patient['name']); ?></h1>
        <p class="text-muted">Patient ID: <?php echo htmlspecialchars($patient['patient_id']); ?> • Your Health Portal</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo $stats['upcoming']; ?></div>
                    <div class="text-white-50">Upcoming Appointments</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo $stats['completed']; ?></div>
                    <div class="text-white-50">Completed Visits</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo count($recent_records); ?></div>
                    <div class="text-white-50">Medical Records</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-file-medical"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0">$<?php echo number_format($outstanding_balance, 2); ?></div>
                    <div class="text-white-50">Outstanding Balance</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="appointments.php?action=book" class="btn btn-primary w-100">
                            <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                            <div>Book Appointment</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="medical_records.php" class="btn btn-info w-100">
                            <i class="fas fa-file-medical fa-2x mb-2"></i>
                            <div>View Medical Records</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="billing.php" class="btn btn-success w-100">
                            <i class="fas fa-receipt fa-2x mb-2"></i>
                            <div>View Bills</div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="profile.php" class="btn btn-warning w-100">
                            <i class="fas fa-user-edit fa-2x mb-2"></i>
                            <div>Update Profile</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Appointments -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Upcoming Appointments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming_appointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No upcoming appointments</h5>
                        <p class="text-muted">Book an appointment to get started!</p>
                        <a href="appointments.php?action=book" class="btn btn-primary">
                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcoming_appointments as $appointment): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <div class="fw-bold"><?php echo formatDate($appointment['appointment_date']); ?></div>
                                            <small class="text-muted"><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($appointment['reason']); ?>">
                                            <?php echo htmlspecialchars($appointment['reason']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $appointment['status'] == 'completed' ? 'success' : 
                                                ($appointment['status'] == 'cancelled' ? 'danger' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="appointments.php?view=<?php echo $appointment['appointment_id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Medical Records and Bills -->
<div class="row">
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Medical Records</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_records)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-file-medical-alt fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No medical records available</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_records as $record): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Dr. <?php echo htmlspecialchars($record['doctor_name']); ?></h6>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($record['specialization']); ?> • 
                                    <?php echo formatDate($record['created_at']); ?>
                                </small>
                                <?php if ($record['diagnosis']): ?>
                                    <div class="mt-1">
                                        <small class="text-primary">
                                            <i class="fas fa-stethoscope me-1"></i>
                                            <?php echo htmlspecialchars($record['diagnosis']); ?>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <a href="medical_records.php?view=<?php echo $record['record_id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Bills</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_bills)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No bills available</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_bills as $bill): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($bill['bill_id']); ?></h6>
                                <small class="text-muted">
                                    <?php echo formatDate($bill['created_at']); ?> • 
                                    Total: $<?php echo number_format($bill['total_amount'], 2); ?>
                                </small>
                                <div class="mt-1">
                                    <span class="badge bg-<?php 
                                        echo $bill['payment_status'] == 'paid' ? 'success' : 
                                            ($bill['payment_status'] == 'partial' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($bill['payment_status']); ?>
                                    </span>
                                    <?php if ($bill['balance_amount'] > 0): ?>
                                        <small class="text-danger ms-2">
                                            Balance: $<?php echo number_format($bill['balance_amount'], 2); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <a href="billing.php?view=<?php echo $bill['bill_id']; ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Health Information -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Your Health Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Personal Information</h6>
                        <ul class="list-unstyled">
                            <li><strong>Patient ID:</strong> <?php echo htmlspecialchars($patient['patient_id']); ?></li>
                            <li><strong>Date of Birth:</strong> <?php echo formatDate($patient['date_of_birth']); ?></li>
                            <li><strong>Gender:</strong> <?php echo ucfirst($patient['gender']); ?></li>
                            <li><strong>Blood Group:</strong> <?php echo $patient['blood_group'] ?: 'Not specified'; ?></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Contact Information</h6>
                        <ul class="list-unstyled">
                            <li><strong>Phone:</strong> <?php echo htmlspecialchars($patient['contact_number']); ?></li>
                            <li><strong>Email:</strong> <?php echo htmlspecialchars($patient['email'] ?: 'Not provided'); ?></li>
                            <li><strong>Address:</strong> <?php echo htmlspecialchars($patient['address'] ?: 'Not provided'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <?php if ($patient['medical_history'] || $patient['allergies']): ?>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <?php if ($patient['medical_history']): ?>
                        <h6>Medical History</h6>
                        <p class="text-muted"><?php echo htmlspecialchars($patient['medical_history']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <?php if ($patient['allergies']): ?>
                        <h6>Allergies</h6>
                        <p class="text-muted"><?php echo htmlspecialchars($patient['allergies']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="text-center mt-3">
                    <a href="profile.php" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>Update Profile Information
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
