<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Appointments';

$pdo = getDB();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ajaxSuccess = true;
    $ajaxMessage = '';
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_appointment':
                $patient_id = $_POST['patient_id'];
                $doctor_id = $_POST['doctor_id'];
                $appointment_date = $_POST['appointment_date'];
                $appointment_time = $_POST['appointment_time'];
                $reason = sanitizeInput($_POST['reason']);
                $notes = sanitizeInput($_POST['notes']);
                
                // Check availability
                if (!checkAppointmentAvailability($doctor_id, $appointment_date, $appointment_time)) {
                    setFlashMessage('error', 'Doctor is not available at the selected time slot.');
                } else {
                    // Generate appointment ID
                    $appointment_id = generateAppointmentId();
                    
                    try {
                        $stmt = $pdo->prepare("
                            INSERT INTO appointments (appointment_id, patient_id, doctor_id, appointment_date, 
                                                   appointment_time, reason, notes, created_by) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([
                            $appointment_id, $patient_id, $doctor_id, $appointment_date,
                            $appointment_time, $reason, $notes, $_SESSION['user_id']
                        ]);
                        
                        logActivity($_SESSION['user_id'], 'Add Appointment', "Added appointment: $appointment_id");
                        setFlashMessage('success', 'Appointment scheduled successfully!');
                    } catch (Exception $e) {
                        $ajaxSuccess = false;
                        $ajaxMessage = 'Error scheduling appointment: ' . $e->getMessage();
                        setFlashMessage('error', $ajaxMessage);
                    }
                }
                break;
                
            case 'update_appointment':
                $appointment_id = $_POST['appointment_id'];
                $patient_id = $_POST['patient_id'];
                $doctor_id = $_POST['doctor_id'];
                $appointment_date = $_POST['appointment_date'];
                $appointment_time = $_POST['appointment_time'];
                $status = $_POST['status'];
                $reason = sanitizeInput($_POST['reason']);
                $notes = sanitizeInput($_POST['notes']);
                
                try {
                    $stmt = $pdo->prepare("
                        UPDATE appointments SET patient_id = ?, doctor_id = ?, appointment_date = ?, 
                                              appointment_time = ?, status = ?, reason = ?, notes = ?, 
                                              updated_at = NOW()
                        WHERE appointment_id = ?
                    ");
                    $stmt->execute([
                        $patient_id, $doctor_id, $appointment_date, $appointment_time,
                        $status, $reason, $notes, $appointment_id
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Update Appointment', "Updated appointment: $appointment_id");
                    setFlashMessage('success', 'Appointment updated successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error updating appointment: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'delete_appointment':
                $appointment_id = $_POST['appointment_id'];
                
                try {
                    $stmt = $pdo->prepare("DELETE FROM appointments WHERE appointment_id = ?");
                    $stmt->execute([$appointment_id]);
                    
                    logActivity($_SESSION['user_id'], 'Delete Appointment', "Deleted appointment: $appointment_id");
                    setFlashMessage('success', 'Appointment deleted successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error deleting appointment: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
        }
        
        if (isAjaxRequest()) {
            jsonResponse(['success' => $ajaxSuccess, 'message' => $ajaxMessage, 'redirect' => 'appointments.php']);
        } else {
            redirect('appointments.php');
        }
    }
}

// Get patients and doctors for dropdowns
$stmt = $pdo->query("SELECT patient_id, name FROM patients ORDER BY name");
$patients = $stmt->fetchAll();

$stmt = $pdo->query("SELECT doctor_id, name, specialization FROM doctors WHERE status = 'active' ORDER BY name");
$doctors = $stmt->fetchAll();

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where_clause = '';
$params = [];

if (!empty($search) || !empty($status_filter) || !empty($date_filter)) {
    $conditions = [];
    if (!empty($search)) {
        $conditions[] = "(p.name LIKE ? OR d.name LIKE ? OR a.appointment_id LIKE ?)";
        $search_term = "%$search%";
        $params = array_merge($params, [$search_term, $search_term, $search_term]);
    }
    if (!empty($status_filter)) {
        $conditions[] = "a.status = ?";
        $params[] = $status_filter;
    }
    if (!empty($date_filter)) {
        $conditions[] = "a.appointment_date = ?";
        $params[] = $date_filter;
    }
    $where_clause = "WHERE " . implode(' AND ', $conditions);
}

// Get total count
$count_sql = "
    SELECT COUNT(*) 
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.patient_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    $where_clause
";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_appointments = $stmt->fetchColumn();
$total_pages = ceil($total_appointments / $limit);

// Get appointments
$sql = "
    SELECT a.*, p.name as patient_name, d.name as doctor_name, d.specialization,
           u.name as created_by_name
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.patient_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    LEFT JOIN users u ON a.created_by = u.id
    $where_clause 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Appointments</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAppointmentModal">
                <i class="fas fa-plus me-2"></i>Schedule Appointment
            </button>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search appointments..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="status">
                            <option value="">All Status</option>
                            <option value="scheduled" <?php echo $status_filter == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                            <option value="confirmed" <?php echo $status_filter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="no_show" <?php echo $status_filter == 'no_show' ? 'selected' : ''; ?>>No Show</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="date" value="<?php echo htmlspecialchars($date_filter); ?>">
                    </div>
                    <div class="col-md-5">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="appointments.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Appointments Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Appointments (<?php echo number_format($total_appointments); ?> total)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Appointment ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary"><?php echo htmlspecialchars($appointment['appointment_id']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                                <td>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($appointment['doctor_name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($appointment['specialization']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div><?php echo formatDate($appointment['appointment_date']); ?></div>
                                        <small class="text-muted"><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($appointment['reason']); ?>">
                                        <?php echo htmlspecialchars($appointment['reason']); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $appointment['status'] == 'completed' ? 'success' : 
                                            ($appointment['status'] == 'cancelled' ? 'danger' : 
                                            ($appointment['status'] == 'confirmed' ? 'primary' : 'warning')); 
                                    ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $appointment['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($appointment['created_by_name'] ?? 'System'); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment('<?php echo $appointment['appointment_id']; ?>')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editAppointment('<?php echo $appointment['appointment_id']; ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteAppointment('<?php echo $appointment['appointment_id']; ?>')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Appointments pagination">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>&date=<?php echo urlencode($date_filter); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Appointment Modal -->
<div class="modal fade" id="addAppointmentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Schedule New Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_appointment">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="patient_id" class="form-label">Patient *</label>
                            <select class="form-control" id="patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['patient_id']; ?>"><?php echo htmlspecialchars($patient['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="doctor_id" class="form-label">Doctor *</label>
                            <select class="form-control" id="doctor_id" name="doctor_id" required>
                                <option value="">Select Doctor</option>
                                <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['doctor_id']; ?>"><?php echo htmlspecialchars($doctor['name'] . ' - ' . $doctor['specialization']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="appointment_date" class="form-label">Date *</label>
                            <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="appointment_time" class="form-label">Time *</label>
                            <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Visit *</label>
                        <input type="text" class="form-control" id="reason" name="reason" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Schedule Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Appointment Modal -->
<div class="modal fade" id="editAppointmentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_appointment">
                    <input type="hidden" name="appointment_id" id="edit_appointment_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_patient_id" class="form-label">Patient *</label>
                            <select class="form-control" id="edit_patient_id" name="patient_id" required>
                                <option value="">Select Patient</option>
                                <?php foreach ($patients as $patient): ?>
                                <option value="<?php echo $patient['patient_id']; ?>"><?php echo htmlspecialchars($patient['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_doctor_id" class="form-label">Doctor *</label>
                            <select class="form-control" id="edit_doctor_id" name="doctor_id" required>
                                <option value="">Select Doctor</option>
                                <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['doctor_id']; ?>"><?php echo htmlspecialchars($doctor['name'] . ' - ' . $doctor['specialization']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_appointment_date" class="form-label">Date *</label>
                            <input type="date" class="form-control" id="edit_appointment_date" name="appointment_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_appointment_time" class="form-label">Time *</label>
                            <input type="time" class="form-control" id="edit_appointment_time" name="appointment_time" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">Status *</label>
                            <select class="form-control" id="edit_status" name="status" required>
                                <option value="scheduled">Scheduled</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="no_show">No Show</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_reason" class="form-label">Reason for Visit *</label>
                            <input type="text" class="form-control" id="edit_reason" name="reason" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="edit_notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Appointment Modal -->
<div class="modal fade" id="deleteAppointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_appointment">
                    <input type="hidden" name="appointment_id" id="delete_appointment_id">
                    
                    <p>Are you sure you want to delete this appointment?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewAppointment(appointmentId) {
    // Implement view appointment functionality
    window.location.href = 'appointment_details.php?id=' + appointmentId;
}

function editAppointment(appointmentId) {
    // Fetch appointment data and populate edit form
    fetch('ajax/get_appointment.php?id=' + appointmentId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const appointment = data.appointment;
                document.getElementById('edit_appointment_id').value = appointment.appointment_id;
                document.getElementById('edit_patient_id').value = appointment.patient_id;
                document.getElementById('edit_doctor_id').value = appointment.doctor_id;
                document.getElementById('edit_appointment_date').value = appointment.appointment_date;
                document.getElementById('edit_appointment_time').value = appointment.appointment_time;
                document.getElementById('edit_status').value = appointment.status;
                document.getElementById('edit_reason').value = appointment.reason;
                document.getElementById('edit_notes').value = appointment.notes || '';
                
                new bootstrap.Modal(document.getElementById('editAppointmentModal')).show();
            } else {
                alert('Error loading appointment data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading appointment data');
        });
}

function deleteAppointment(appointmentId) {
    document.getElementById('delete_appointment_id').value = appointmentId;
    new bootstrap.Modal(document.getElementById('deleteAppointmentModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
