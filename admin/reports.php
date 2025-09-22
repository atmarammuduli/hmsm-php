<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Reports & Analytics';

$pdo = getDB();

// Get date range parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
$report_type = isset($_GET['report_type']) ? $_GET['report_type'] : 'overview';

// Overview Statistics
$overview_stats = [];

// Total patients
$stmt = $pdo->query("SELECT COUNT(*) as total FROM patients");
$overview_stats['total_patients'] = $stmt->fetch()['total'];

// Total doctors
$stmt = $pdo->query("SELECT COUNT(*) as total FROM doctors WHERE status = 'active'");
$overview_stats['total_doctors'] = $stmt->fetch()['total'];

// Total appointments
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments WHERE appointment_date BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$overview_stats['total_appointments'] = $stmt->fetch()['total'];

// Completed appointments
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments WHERE appointment_date BETWEEN ? AND ? AND status = 'completed'");
$stmt->execute([$start_date, $end_date]);
$overview_stats['completed_appointments'] = $stmt->fetch()['total'];

// Total revenue
$stmt = $pdo->prepare("SELECT COALESCE(SUM(paid_amount), 0) as total FROM billing WHERE payment_date BETWEEN ? AND ?");
$stmt->execute([$start_date, $end_date]);
$overview_stats['total_revenue'] = $stmt->fetch()['total'];

// Pending revenue
$stmt = $pdo->prepare("SELECT COALESCE(SUM(balance_amount), 0) as total FROM billing WHERE created_at BETWEEN ? AND ? AND payment_status != 'paid'");
$stmt->execute([$start_date, $end_date]);
$overview_stats['pending_revenue'] = $stmt->fetch()['total'];

// Patient Flow Report
$patient_flow = [];
$stmt = $pdo->prepare("
    SELECT DATE(appointment_date) as date, COUNT(*) as appointments
    FROM appointments 
    WHERE appointment_date BETWEEN ? AND ?
    GROUP BY DATE(appointment_date)
    ORDER BY date
");
$stmt->execute([$start_date, $end_date]);
$patient_flow = $stmt->fetchAll();

// Doctor Workload Report
$doctor_workload = [];
$stmt = $pdo->prepare("
    SELECT d.name, d.specialization, COUNT(a.appointment_id) as appointment_count,
           COALESCE(SUM(b.total_amount), 0) as revenue
    FROM doctors d
    LEFT JOIN appointments a ON d.doctor_id = a.doctor_id AND a.appointment_date BETWEEN ? AND ?
    LEFT JOIN billing b ON a.appointment_id = b.appointment_id
    WHERE d.status = 'active'
    GROUP BY d.doctor_id, d.name, d.specialization
    ORDER BY appointment_count DESC
");
$stmt->execute([$start_date, $end_date]);
$doctor_workload = $stmt->fetchAll();

// Revenue Report
$revenue_report = [];
$stmt = $pdo->prepare("
    SELECT DATE(created_at) as date, 
           COUNT(*) as bills,
           COALESCE(SUM(total_amount), 0) as total_amount,
           COALESCE(SUM(paid_amount), 0) as paid_amount,
           COALESCE(SUM(balance_amount), 0) as balance_amount
    FROM billing 
    WHERE created_at BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY date
");
$stmt->execute([$start_date, $end_date]);
$revenue_report = $stmt->fetchAll();

// Medicine Usage Report
$medicine_usage = [];
$stmt = $pdo->prepare("
    SELECT m.name, m.generic_name, m.category,
           COUNT(p.prescription_id) as prescription_count,
           SUM(p.quantity) as total_quantity
    FROM medicines m
    LEFT JOIN prescriptions p ON m.medicine_id = p.medicine_id
    LEFT JOIN medical_records mr ON p.medical_record_id = mr.record_id
    WHERE mr.created_at BETWEEN ? AND ?
    GROUP BY m.medicine_id, m.name, m.generic_name, m.category
    ORDER BY prescription_count DESC
    LIMIT 10
");
$stmt->execute([$start_date, $end_date]);
$medicine_usage = $stmt->fetchAll();

// Low Stock Medicines
$low_stock_medicines = [];
$stmt = $pdo->query("
    SELECT name, generic_name, stock_quantity, min_stock_level, 
           (stock_quantity - min_stock_level) as deficit
    FROM medicines 
    WHERE status = 'active' AND stock_quantity <= min_stock_level
    ORDER BY deficit ASC
");
$low_stock_medicines = $stmt->fetchAll();

// Expiring Medicines
$expiring_medicines = [];
$stmt = $pdo->query("
    SELECT name, generic_name, expiry_date, stock_quantity,
           DATEDIFF(expiry_date, CURDATE()) as days_until_expiry
    FROM medicines 
    WHERE status = 'active' AND expiry_date IS NOT NULL 
    AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
    ORDER BY expiry_date ASC
");
$expiring_medicines = $stmt->fetchAll();

// Monthly Revenue Chart Data
$monthly_revenue = [];
$stmt = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
           COALESCE(SUM(paid_amount), 0) as revenue
    FROM billing 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month
");
$monthly_revenue = $stmt->fetchAll();

// Appointment Status Distribution
$appointment_status = [];
$stmt = $pdo->prepare("
    SELECT status, COUNT(*) as count
    FROM appointments 
    WHERE appointment_date BETWEEN ? AND ?
    GROUP BY status
");
$stmt->execute([$start_date, $end_date]);
$appointment_status = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Reports & Analytics</h1>
            <div class="btn-group">
                <button class="btn btn-outline-primary" onclick="exportReport('pdf')">
                    <i class="fas fa-file-pdf me-2"></i>Export PDF
                </button>
                <button class="btn btn-outline-success" onclick="exportReport('excel')">
                    <i class="fas fa-file-excel me-2"></i>Export Excel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Date Range Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="report_type" class="form-label">Report Type</label>
                        <select class="form-control" id="report_type" name="report_type">
                            <option value="overview" <?php echo $report_type == 'overview' ? 'selected' : ''; ?>>Overview</option>
                            <option value="financial" <?php echo $report_type == 'financial' ? 'selected' : ''; ?>>Financial</option>
                            <option value="medical" <?php echo $report_type == 'medical' ? 'selected' : ''; ?>>Medical</option>
                            <option value="inventory" <?php echo $report_type == 'inventory' ? 'selected' : ''; ?>>Inventory</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-2"></i>Generate Report
                            </button>
                            <a href="reports.php" class="btn btn-outline-secondary">
                                <i class="fas fa-refresh me-2"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Overview Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo number_format($overview_stats['total_patients']); ?></div>
                    <div class="text-white-50">Total Patients</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo number_format($overview_stats['total_appointments']); ?></div>
                    <div class="text-white-50">Appointments</div>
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
                    <div class="h4 mb-0">$<?php echo number_format($overview_stats['total_revenue'], 2); ?></div>
                    <div class="text-white-50">Revenue</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h4 mb-0"><?php echo number_format($overview_stats['completed_appointments']); ?></div>
                    <div class="text-white-50">Completed</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Monthly Revenue Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Appointment Status</h5>
            </div>
            <div class="card-body">
                <canvas id="appointmentStatusChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Patient Flow Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Patient Flow - Daily Appointments</h5>
            </div>
            <div class="card-body">
                <canvas id="patientFlowChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Reports Tables -->
<div class="row">
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Doctor Workload</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Appointments</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctor_workload as $doctor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($doctor['name']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $doctor['appointment_count']; ?></span>
                                </td>
                                <td>$<?php echo number_format($doctor['revenue'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top Medicine Usage</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Category</th>
                                <th>Prescriptions</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicine_usage as $medicine): ?>
                            <tr>
                                <td>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($medicine['name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($medicine['generic_name']); ?></small>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($medicine['category']); ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo $medicine['prescription_count']; ?></span>
                                </td>
                                <td><?php echo $medicine['total_quantity']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts Row -->
<div class="row">
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Low Stock Alert</h5>
            </div>
            <div class="card-body">
                <?php if (empty($low_stock_medicines)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>All medicines are well stocked!
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Current Stock</th>
                                    <th>Min Level</th>
                                    <th>Deficit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($low_stock_medicines as $medicine): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                    <td><?php echo $medicine['stock_quantity']; ?></td>
                                    <td><?php echo $medicine['min_stock_level']; ?></td>
                                    <td>
                                        <span class="badge bg-danger"><?php echo $medicine['deficit']; ?></span>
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
    
    <div class="col-xl-6 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Expiring Medicines</h5>
            </div>
            <div class="card-body">
                <?php if (empty($expiring_medicines)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>No medicines expiring in the next 30 days!
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Expiry Date</th>
                                    <th>Days Left</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($expiring_medicines as $medicine): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                                    <td><?php echo formatDate($medicine['expiry_date']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $medicine['days_until_expiry'] <= 7 ? 'danger' : 'warning'; ?>">
                                            <?php echo $medicine['days_until_expiry']; ?> days
                                        </span>
                                    </td>
                                    <td><?php echo $medicine['stock_quantity']; ?></td>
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

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($monthly_revenue, 'month')); ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?php echo json_encode(array_column($monthly_revenue, 'revenue')); ?>,
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Appointment Status Chart
const appointmentStatusCtx = document.getElementById('appointmentStatusChart').getContext('2d');
const appointmentStatusChart = new Chart(appointmentStatusCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($appointment_status, 'status')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($appointment_status, 'count')); ?>,
            backgroundColor: [
                '#667eea',
                '#764ba2',
                '#28a745',
                '#dc3545',
                '#ffc107'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Patient Flow Chart
const patientFlowCtx = document.getElementById('patientFlowChart').getContext('2d');
const patientFlowChart = new Chart(patientFlowCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($patient_flow, 'date')); ?>,
        datasets: [{
            label: 'Appointments',
            data: <?php echo json_encode(array_column($patient_flow, 'appointments')); ?>,
            backgroundColor: 'rgba(102, 126, 234, 0.8)',
            borderColor: '#667eea',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Export functions
function exportReport(format) {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const reportType = document.getElementById('report_type').value;
    
    const url = `export_report.php?format=${format}&start_date=${startDate}&end_date=${endDate}&report_type=${reportType}`;
    window.open(url, '_blank');
}
</script>

<?php require_once '../includes/footer.php'; ?>
