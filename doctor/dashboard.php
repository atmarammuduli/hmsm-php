<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is doctor
if (!isLoggedIn() || !hasRole('doctor')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Doctor Dashboard';

$pdo = getDB();

// Get doctor information
$stmt = $pdo->prepare("SELECT * FROM doctors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$doctor = $stmt->fetch();

if (!$doctor) {
    setFlashMessage('error', 'Doctor profile not found. Please contact administrator.');
    redirect('../login.php');
}

// Get today's appointments
$stmt = $pdo->prepare("
    SELECT a.*, p.name as patient_name, p.contact_number, p.date_of_birth
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.patient_id 
    WHERE a.doctor_id = ? AND a.appointment_date = CURDATE()
    ORDER BY a.appointment_time ASC
");
$stmt->execute([$doctor['doctor_id']]);
$today_appointments = $stmt->fetchAll();

// Get upcoming appointments
$stmt = $pdo->prepare("
    SELECT a.*, p.name as patient_name, p.contact_number
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.patient_id 
    WHERE a.doctor_id = ? AND a.appointment_date > CURDATE() AND a.status = 'scheduled'
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
    LIMIT 5
");
$stmt->execute([$doctor['doctor_id']]);
$upcoming_appointments = $stmt->fetchAll();

// Get recent patients
$stmt = $pdo->prepare("
    SELECT DISTINCT p.*, MAX(a.appointment_date) as last_visit
    FROM patients p 
    JOIN appointments a ON p.patient_id = a.patient_id 
    WHERE a.doctor_id = ?
    GROUP BY p.patient_id
    ORDER BY last_visit DESC
    LIMIT 5
");
$stmt->execute([$doctor['doctor_id']]);
$recent_patients = $stmt->fetchAll();

// Get appointment statistics
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_appointments,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled,
        SUM(CASE WHEN appointment_date = CURDATE() THEN 1 ELSE 0 END) as today
    FROM appointments 
    WHERE doctor_id = ? AND appointment_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
");
$stmt->execute([$doctor['doctor_id']]);
$stats = $stmt->fetch();

// Get recent medical records
$stmt = $pdo->prepare("
    SELECT mr.*, p.name as patient_name
    FROM medical_records mr 
    JOIN patients p ON mr.patient_id = p.patient_id 
    WHERE mr.doctor_id = ?
    ORDER BY mr.created_at DESC
    LIMIT 5
");
$stmt->execute([$doctor['doctor_id']]);
$recent_records = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">Welcome, Dr. <?php echo htmlspecialchars($doctor['name']); ?></h1>
        <p class="text-muted"><?php echo htmlspecialchars($doctor['specialization']); ?> • Today's Schedule</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo $stats['today']; ?></div>
                    <div class="text-white-50">Today's Appointments</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo $stats['completed']; ?></div>
                    <div class="text-white-50">Completed (30 days)</div>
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
                    <div class="h4 mb-0"><?php echo $stats['scheduled']; ?></div>
                    <div class="text-white-50">Scheduled</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo count($recent_patients); ?></div>
                    <div class="text-white-50">Recent Patients</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's Appointments -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Today's Appointments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($today_appointments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No appointments scheduled for today</h5>
                        <p class="text-muted">Enjoy your free day!</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Contact</th>
                                    <th>Age</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($today_appointments as $appointment): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold"><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($appointment['patient_name']); ?></div>
                                            <small class="text-muted">ID: <?php echo htmlspecialchars($appointment['patient_id']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($appointment['contact_number']); ?></td>
                                    <td>
                                        <?php 
                                        $age = date_diff(date_create($appointment['date_of_birth']), date_create('today'))->y;
                                        echo $age . ' years';
                                        ?>
                                    </td>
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
                                        <div class="btn-group" role="group">
                                            <a href="medical_records.php?action=add&appointment_id=<?php echo $appointment['appointment_id']; ?>" class="btn btn-sm btn-primary" title="Add Medical Record">
                                                <i class="fas fa-file-medical"></i>
                                            </a>
                                            <a href="appointments.php?view=<?php echo $appointment['appointment_id']; ?>" class="btn btn-sm btn-outline-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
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

<!-- Upcoming Appointments and Recent Patients -->
<div class="row">
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Upcoming Appointments</h5>
            </div>
            <div class="card-body">
                <?php if (empty($upcoming_appointments)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-calendar-plus fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No upcoming appointments</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($upcoming_appointments as $appointment): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($appointment['patient_name']); ?></h6>
                                <small class="text-muted">
                                    <?php echo formatDate($appointment['appointment_date']); ?> at 
                                    <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                </small>
                            </div>
                            <span class="badge bg-primary rounded-pill">
                                <?php echo date('M j', strtotime($appointment['appointment_date'])); ?>
                            </span>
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
                <h5 class="card-title mb-0">Recent Patients</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_patients)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-user-friends fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No recent patients</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_patients as $patient): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($patient['name']); ?></h6>
                                <small class="text-muted">
                                    ID: <?php echo htmlspecialchars($patient['patient_id']); ?> • 
                                    Last visit: <?php echo formatDate($patient['last_visit']); ?>
                                </small>
                            </div>
                            <a href="patients.php?view=<?php echo $patient['patient_id']; ?>" class="btn btn-sm btn-outline-primary">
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

<!-- Recent Medical Records -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Medical Records</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_records)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-file-medical-alt fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No recent medical records</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Diagnosis</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_records as $record): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['patient_name']); ?></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($record['diagnosis']); ?>">
                                            <?php echo htmlspecialchars($record['diagnosis']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo formatDate($record['created_at']); ?></td>
                                    <td>
                                        <a href="medical_records.php?view=<?php echo $record['record_id']; ?>" class="btn btn-sm btn-outline-primary">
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

<?php require_once '../includes/footer.php'; ?>
