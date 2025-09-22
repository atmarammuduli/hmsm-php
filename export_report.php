<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in and has admin role
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('login.php');
}

$format = $_GET['format'] ?? 'pdf';
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$report_type = $_GET['report_type'] ?? 'overview';

$pdo = getDB();

// Get report data based on type
switch ($report_type) {
    case 'financial':
        $title = 'Financial Report';
        $data = getFinancialReportData($pdo, $start_date, $end_date);
        break;
    case 'medical':
        $title = 'Medical Report';
        $data = getMedicalReportData($pdo, $start_date, $end_date);
        break;
    case 'inventory':
        $title = 'Inventory Report';
        $data = getInventoryReportData($pdo);
        break;
    default:
        $title = 'Overview Report';
        $data = getOverviewReportData($pdo, $start_date, $end_date);
        break;
}

if ($format === 'excel') {
    exportToExcel($title, $data, $start_date, $end_date);
} else {
    exportToPDF($title, $data, $start_date, $end_date);
}

function getOverviewReportData($pdo, $start_date, $end_date) {
    $data = [];
    
    // Basic statistics
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM patients");
    $data['total_patients'] = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM doctors WHERE status = 'active'");
    $data['total_doctors'] = $stmt->fetch()['total'];
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments WHERE appointment_date BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $data['total_appointments'] = $stmt->fetch()['total'];
    
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(paid_amount), 0) as total FROM billing WHERE payment_date BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $data['total_revenue'] = $stmt->fetch()['total'];
    
    // Daily appointments
    $stmt = $pdo->prepare("
        SELECT DATE(appointment_date) as date, COUNT(*) as appointments
        FROM appointments 
        WHERE appointment_date BETWEEN ? AND ?
        GROUP BY DATE(appointment_date)
        ORDER BY date
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['daily_appointments'] = $stmt->fetchAll();
    
    return $data;
}

function getFinancialReportData($pdo, $start_date, $end_date) {
    $data = [];
    
    // Revenue summary
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(total_amount), 0) as total_billed,
            COALESCE(SUM(paid_amount), 0) as total_paid,
            COALESCE(SUM(balance_amount), 0) as total_balance,
            COUNT(*) as total_bills
        FROM billing 
        WHERE created_at BETWEEN ? AND ?
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['revenue_summary'] = $stmt->fetch();
    
    // Daily revenue
    $stmt = $pdo->prepare("
        SELECT DATE(created_at) as date, 
               COUNT(*) as bills,
               COALESCE(SUM(total_amount), 0) as total_amount,
               COALESCE(SUM(paid_amount), 0) as paid_amount
        FROM billing 
        WHERE created_at BETWEEN ? AND ?
        GROUP BY DATE(created_at)
        ORDER BY date
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['daily_revenue'] = $stmt->fetchAll();
    
    // Payment methods
    $stmt = $pdo->prepare("
        SELECT payment_method, COUNT(*) as count, COALESCE(SUM(amount), 0) as total
        FROM payments p
        JOIN billing b ON p.bill_id = b.bill_id
        WHERE b.created_at BETWEEN ? AND ?
        GROUP BY payment_method
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['payment_methods'] = $stmt->fetchAll();
    
    return $data;
}

function getMedicalReportData($pdo, $start_date, $end_date) {
    $data = [];
    
    // Doctor workload
    $stmt = $pdo->prepare("
        SELECT d.name, d.specialization, COUNT(a.appointment_id) as appointment_count
        FROM doctors d
        LEFT JOIN appointments a ON d.doctor_id = a.doctor_id AND a.appointment_date BETWEEN ? AND ?
        WHERE d.status = 'active'
        GROUP BY d.doctor_id, d.name, d.specialization
        ORDER BY appointment_count DESC
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['doctor_workload'] = $stmt->fetchAll();
    
    // Common diagnoses
    $stmt = $pdo->prepare("
        SELECT diagnosis, COUNT(*) as count
        FROM medical_records 
        WHERE created_at BETWEEN ? AND ? AND diagnosis IS NOT NULL AND diagnosis != ''
        GROUP BY diagnosis
        ORDER BY count DESC
        LIMIT 10
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['common_diagnoses'] = $stmt->fetchAll();
    
    // Medicine usage
    $stmt = $pdo->prepare("
        SELECT m.name, m.generic_name, COUNT(p.prescription_id) as prescription_count
        FROM medicines m
        LEFT JOIN prescriptions p ON m.medicine_id = p.medicine_id
        LEFT JOIN medical_records mr ON p.medical_record_id = mr.record_id
        WHERE mr.created_at BETWEEN ? AND ?
        GROUP BY m.medicine_id, m.name, m.generic_name
        ORDER BY prescription_count DESC
        LIMIT 10
    ");
    $stmt->execute([$start_date, $end_date]);
    $data['medicine_usage'] = $stmt->fetchAll();
    
    return $data;
}

function getInventoryReportData($pdo) {
    $data = [];
    
    // All medicines
    $stmt = $pdo->query("
        SELECT name, generic_name, category, stock_quantity, min_stock_level, unit_price, status
        FROM medicines 
        ORDER BY name
    ");
    $data['medicines'] = $stmt->fetchAll();
    
    // Low stock medicines
    $stmt = $pdo->query("
        SELECT name, generic_name, stock_quantity, min_stock_level, 
               (stock_quantity - min_stock_level) as deficit
        FROM medicines 
        WHERE status = 'active' AND stock_quantity <= min_stock_level
        ORDER BY deficit ASC
    ");
    $data['low_stock'] = $stmt->fetchAll();
    
    // Expiring medicines
    $stmt = $pdo->query("
        SELECT name, generic_name, expiry_date, stock_quantity,
               DATEDIFF(expiry_date, CURDATE()) as days_until_expiry
        FROM medicines 
        WHERE status = 'active' AND expiry_date IS NOT NULL 
        AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ORDER BY expiry_date ASC
    ");
    $data['expiring'] = $stmt->fetchAll();
    
    return $data;
}

function exportToExcel($title, $data, $start_date, $end_date) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $title . '_' . $start_date . '_to_' . $end_date . '.xls"');
    
    echo "<table border='1'>";
    echo "<tr><th colspan='4'><h2>$title</h2></th></tr>";
    echo "<tr><th colspan='4'>Period: $start_date to $end_date</th></tr>";
    echo "<tr><th colspan='4'>Generated: " . date('Y-m-d H:i:s') . "</th></tr>";
    echo "<tr><td colspan='4'>&nbsp;</td></tr>";
    
    // Add data based on report type
    if (isset($data['total_patients'])) {
        echo "<tr><th>Metric</th><th>Value</th><th colspan='2'></th></tr>";
        echo "<tr><td>Total Patients</td><td>" . $data['total_patients'] . "</td><td colspan='2'></td></tr>";
        echo "<tr><td>Total Doctors</td><td>" . $data['total_doctors'] . "</td><td colspan='2'></td></tr>";
        echo "<tr><td>Total Appointments</td><td>" . $data['total_appointments'] . "</td><td colspan='2'></td></tr>";
        echo "<tr><td>Total Revenue</td><td>$" . number_format($data['total_revenue'], 2) . "</td><td colspan='2'></td></tr>";
    }
    
    if (isset($data['revenue_summary'])) {
        echo "<tr><th>Financial Summary</th><th>Amount</th><th colspan='2'></th></tr>";
        echo "<tr><td>Total Billed</td><td>$" . number_format($data['revenue_summary']['total_billed'], 2) . "</td><td colspan='2'></td></tr>";
        echo "<tr><td>Total Paid</td><td>$" . number_format($data['revenue_summary']['total_paid'], 2) . "</td><td colspan='2'></td></tr>";
        echo "<tr><td>Total Balance</td><td>$" . number_format($data['revenue_summary']['total_balance'], 2) . "</td><td colspan='2'></td></tr>";
    }
    
    if (isset($data['daily_appointments'])) {
        echo "<tr><td colspan='4'>&nbsp;</td></tr>";
        echo "<tr><th>Date</th><th>Appointments</th><th colspan='2'></th></tr>";
        foreach ($data['daily_appointments'] as $row) {
            echo "<tr><td>" . $row['date'] . "</td><td>" . $row['appointments'] . "</td><td colspan='2'></td></tr>";
        }
    }
    
    if (isset($data['doctor_workload'])) {
        echo "<tr><td colspan='4'>&nbsp;</td></tr>";
        echo "<tr><th>Doctor</th><th>Specialization</th><th>Appointments</th><th></th></tr>";
        foreach ($data['doctor_workload'] as $row) {
            echo "<tr><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['specialization']) . "</td><td>" . $row['appointment_count'] . "</td><td></td></tr>";
        }
    }
    
    if (isset($data['medicines'])) {
        echo "<tr><td colspan='4'>&nbsp;</td></tr>";
        echo "<tr><th>Medicine</th><th>Category</th><th>Stock</th><th>Price</th></tr>";
        foreach ($data['medicines'] as $row) {
            echo "<tr><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['category']) . "</td><td>" . $row['stock_quantity'] . "</td><td>$" . number_format($row['unit_price'], 2) . "</td></tr>";
        }
    }
    
    echo "</table>";
}

function exportToPDF($title, $data, $start_date, $end_date) {
    // Simple HTML to PDF conversion
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $title . '_' . $start_date . '_to_' . $end_date . '.pdf"');
    
    echo "<!DOCTYPE html>";
    echo "<html><head><title>$title</title></head><body>";
    echo "<h1>$title</h1>";
    echo "<p><strong>Period:</strong> $start_date to $end_date</p>";
    echo "<p><strong>Generated:</strong> " . date('Y-m-d H:i:s') . "</p>";
    
    // Add data based on report type
    if (isset($data['total_patients'])) {
        echo "<h2>Overview Statistics</h2>";
        echo "<ul>";
        echo "<li>Total Patients: " . $data['total_patients'] . "</li>";
        echo "<li>Total Doctors: " . $data['total_doctors'] . "</li>";
        echo "<li>Total Appointments: " . $data['total_appointments'] . "</li>";
        echo "<li>Total Revenue: $" . number_format($data['total_revenue'], 2) . "</li>";
        echo "</ul>";
    }
    
    if (isset($data['revenue_summary'])) {
        echo "<h2>Financial Summary</h2>";
        echo "<ul>";
        echo "<li>Total Billed: $" . number_format($data['revenue_summary']['total_billed'], 2) . "</li>";
        echo "<li>Total Paid: $" . number_format($data['revenue_summary']['total_paid'], 2) . "</li>";
        echo "<li>Total Balance: $" . number_format($data['revenue_summary']['total_balance'], 2) . "</li>";
        echo "</ul>";
    }
    
    if (isset($data['daily_appointments'])) {
        echo "<h2>Daily Appointments</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Date</th><th>Appointments</th></tr>";
        foreach ($data['daily_appointments'] as $row) {
            echo "<tr><td>" . $row['date'] . "</td><td>" . $row['appointments'] . "</td></tr>";
        }
        echo "</table>";
    }
    
    if (isset($data['doctor_workload'])) {
        echo "<h2>Doctor Workload</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Doctor</th><th>Specialization</th><th>Appointments</th></tr>";
        foreach ($data['doctor_workload'] as $row) {
            echo "<tr><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['specialization']) . "</td><td>" . $row['appointment_count'] . "</td></tr>";
        }
        echo "</table>";
    }
    
    if (isset($data['medicines'])) {
        echo "<h2>Medicine Inventory</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Medicine</th><th>Category</th><th>Stock</th><th>Price</th></tr>";
        foreach ($data['medicines'] as $row) {
            echo "<tr><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['category']) . "</td><td>" . $row['stock_quantity'] . "</td><td>$" . number_format($row['unit_price'], 2) . "</td></tr>";
        }
        echo "</table>";
    }
    
    echo "</body></html>";
}
?>
