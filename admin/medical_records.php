<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Medical Records Management';

$pdo = getDB();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_record':
                $patient_id = $_POST['patient_id'];
                $doctor_id = $_POST['doctor_id'];
                $appointment_id = $_POST['appointment_id'] ?: null;
                $diagnosis = sanitizeInput($_POST['diagnosis']);
                $symptoms = sanitizeInput($_POST['symptoms']);
                $prescription = sanitizeInput($_POST['prescription']);
                $lab_tests = sanitizeInput($_POST['lab_tests']);
                $vital_signs = json_encode([
                    'bp_systolic' => $_POST['bp_systolic'],
                    'bp_diastolic' => $_POST['bp_diastolic'],
                    'heart_rate' => $_POST['heart_rate'],
                    'temperature' => $_POST['temperature'],
                    'weight' => $_POST['weight'],
                    'height' => $_POST['height']
                ]);
                $notes = sanitizeInput($_POST['notes']);
                $follow_up_date = $_POST['follow_up_date'] ?: null;
                
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO medical_records (patient_id, doctor_id, appointment_id, diagnosis, 
                                                   symptoms, prescription, lab_tests, vital_signs, notes, follow_up_date) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $patient_id, $doctor_id, $appointment_id, $diagnosis,
                        $symptoms, $prescription, $lab_tests, $vital_signs, $notes, $follow_up_date
                    ]);
                    
                    $record_id = $pdo->lastInsertId();
                    
                    // Add prescriptions if any
                    if (!empty($_POST['medicines'])) {
                        foreach ($_POST['medicines'] as $medicine) {
                            if (!empty($medicine['medicine_id']) && !empty($medicine['dosage'])) {
                                $stmt = $pdo->prepare("
                                    INSERT INTO prescriptions (medical_record_id, medicine_id, dosage, frequency, duration, quantity, instructions) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?)
                                ");
                                $stmt->execute([
                                    $record_id, $medicine['medicine_id'], $medicine['dosage'],
                                    $medicine['frequency'], $medicine['duration'], $medicine['quantity'], $medicine['instructions']
                                ]);
                            }
                        }
                    }
                    
                    logActivity($_SESSION['user_id'], 'Add Medical Record', "Added medical record for patient: $patient_id");
                    setFlashMessage('success', 'Medical record added successfully!');
                } catch (Exception $e) {
                    setFlashMessage('error', 'Error adding medical record: ' . $e->getMessage());
                }
                break;
                
            case 'update_record':
                $record_id = $_POST['record_id'];
                $diagnosis = sanitizeInput($_POST['diagnosis']);
                $symptoms = sanitizeInput($_POST['symptoms']);
                $prescription = sanitizeInput($_POST['prescription']);
                $lab_tests = sanitizeInput($_POST['lab_tests']);
                $vital_signs = json_encode([
                    'bp_systolic' => $_POST['bp_systolic'],
                    'bp_diastolic' => $_POST['bp_diastolic'],
                    'heart_rate' => $_POST['heart_rate'],
                    'temperature' => $_POST['temperature'],
                    'weight' => $_POST['weight'],
                    'height' => $_POST['height']
                ]);
                $notes = sanitizeInput($_POST['notes']);
                $follow_up_date = $_POST['follow_up_date'] ?: null;
                
                try {
                    $stmt = $pdo->prepare("
                        UPDATE medical_records SET diagnosis = ?, symptoms = ?, prescription = ?, 
                                                  lab_tests = ?, vital_signs = ?, notes = ?, 
                                                  follow_up_date = ?, updated_at = NOW()
                        WHERE record_id = ?
                    ");
                    $stmt->execute([
                        $diagnosis, $symptoms, $prescription, $lab_tests,
                        $vital_signs, $notes, $follow_up_date, $record_id
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Update Medical Record', "Updated medical record: $record_id");
                    setFlashMessage('success', 'Medical record updated successfully!');
                } catch (Exception $e) {
                    setFlashMessage('error', 'Error updating medical record: ' . $e->getMessage());
                }
                break;
                
            case 'delete_record':
                $record_id = $_POST['record_id'];
                
                try {
                    // Delete prescriptions first
                    $stmt = $pdo->prepare("DELETE FROM prescriptions WHERE medical_record_id = ?");
                    $stmt->execute([$record_id]);
                    
                    // Delete medical record
                    $stmt = $pdo->prepare("DELETE FROM medical_records WHERE record_id = ?");
                    $stmt->execute([$record_id]);
                    
                    logActivity($_SESSION['user_id'], 'Delete Medical Record', "Deleted medical record: $record_id");
                    setFlashMessage('success', 'Medical record deleted successfully!');
                } catch (Exception $e) {
                    setFlashMessage('error', 'Error deleting medical record: ' . $e->getMessage());
                }
                break;
        }
        
        redirect('medical_records.php');
    }
}

// Get patients, doctors, and medicines for dropdowns
$stmt = $pdo->query("SELECT patient_id, name FROM patients ORDER BY name");
$patients = $stmt->fetchAll();

$stmt = $pdo->query("SELECT doctor_id, name, specialization FROM doctors WHERE status = 'active' ORDER BY name");
$doctors = $stmt->fetchAll();

$stmt = $pdo->query("SELECT medicine_id, name, strength FROM medicines WHERE status = 'active' ORDER BY name");
$medicines = $stmt->fetchAll();

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$patient_filter = isset($_GET['patient']) ? $_GET['patient'] : '';
$doctor_filter = isset($_GET['doctor']) ? $_GET['doctor'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where_clause = '';
$params = [];

if (!empty($search) || !empty($patient_filter) || !empty($doctor_filter)) {
    $conditions = [];
    if (!empty($search)) {
        $conditions[] = "(p.name LIKE ? OR d.name LIKE ? OR mr.diagnosis LIKE ?)";
        $search_term = "%$search%";
        $params = array_merge($params, [$search_term, $search_term, $search_term]);
    }
    if (!empty($patient_filter)) {
        $conditions[] = "mr.patient_id = ?";
        $params[] = $patient_filter;
    }
    if (!empty($doctor_filter)) {
        $conditions[] = "mr.doctor_id = ?";
        $params[] = $doctor_filter;
    }
    $where_clause = "WHERE " . implode(' AND ', $conditions);
}

// Get total count
$count_sql = "
    SELECT COUNT(*) 
    FROM medical_records mr 
    JOIN patients p ON mr.patient_id = p.patient_id 
    JOIN doctors d ON mr.doctor_id = d.doctor_id 
    $where_clause
";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_records = $stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Get medical records
$sql = "
    SELECT mr.*, p.name as patient_name, d.name as doctor_name, d.specialization,
           a.appointment_id, a.appointment_date
    FROM medical_records mr 
    JOIN patients p ON mr.patient_id = p.patient_id 
    JOIN doctors d ON mr.doctor_id = d.doctor_id 
    LEFT JOIN appointments a ON mr.appointment_id = a.appointment_id
    $where_clause 
    ORDER BY mr.created_at DESC 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$medical_records = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Medical Records Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRecordModal">
                <i class="fas fa-plus me-2"></i>Add Medical Record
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
                            <input type="text" class="form-control" name="search" placeholder="Search records..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="patient">
                            <option value="">All Patients</option>
                            <?php foreach ($patients as $patient): ?>
                            <option value="<?php echo $patient['patient_id']; ?>" <?php echo $patient_filter == $patient['patient_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($patient['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="doctor">
                            <option value="">All Doctors</option>
                            <?php foreach ($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['doctor_id']; ?>" <?php echo $doctor_filter == $doctor['doctor_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($doctor['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="medical_records.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Medical Records Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Medical Records (<?php echo number_format($total_records); ?> total)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Record ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Diagnosis</th>
                                <th>Date</th>
                                <th>Follow-up</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medical_records as $record): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary">#<?php echo $record['record_id']; ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($record['patient_name']); ?></td>
                                <td>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($record['doctor_name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($record['specialization']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($record['diagnosis']); ?>">
                                        <?php echo htmlspecialchars($record['diagnosis']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div><?php echo formatDate($record['created_at']); ?></div>
                                        <?php if ($record['appointment_date']): ?>
                                            <small class="text-muted">Appt: <?php echo formatDate($record['appointment_date']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($record['follow_up_date']): ?>
                                        <span class="badge bg-info"><?php echo formatDate($record['follow_up_date']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewRecord('<?php echo $record['record_id']; ?>')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editRecord('<?php echo $record['record_id']; ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteRecord('<?php echo $record['record_id']; ?>')" title="Delete">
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
                <nav aria-label="Medical records pagination">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&patient=<?php echo urlencode($patient_filter); ?>&doctor=<?php echo urlencode($doctor_filter); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Medical Record Modal -->
<div class="modal fade" id="addRecordModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Medical Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_record">
                    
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
                            <label for="appointment_id" class="form-label">Appointment (Optional)</label>
                            <select class="form-control" id="appointment_id" name="appointment_id">
                                <option value="">Select Appointment</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="follow_up_date" class="form-label">Follow-up Date</label>
                            <input type="date" class="form-control" id="follow_up_date" name="follow_up_date">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="diagnosis" class="form-label">Diagnosis *</label>
                            <input type="text" class="form-control" id="diagnosis" name="diagnosis" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="symptoms" class="form-label">Symptoms</label>
                            <input type="text" class="form-control" id="symptoms" name="symptoms">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prescription" class="form-label">Prescription</label>
                            <textarea class="form-control" id="prescription" name="prescription" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lab_tests" class="form-label">Lab Tests</label>
                            <textarea class="form-control" id="lab_tests" name="lab_tests" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <!-- Vital Signs -->
                    <div class="row">
                        <div class="col-12 mb-3">
                            <h6>Vital Signs</h6>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="bp_systolic" class="form-label">BP Systolic</label>
                            <input type="number" class="form-control" id="bp_systolic" name="bp_systolic" min="0" max="300">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="bp_diastolic" class="form-label">BP Diastolic</label>
                            <input type="number" class="form-control" id="bp_diastolic" name="bp_diastolic" min="0" max="200">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="heart_rate" class="form-label">Heart Rate</label>
                            <input type="number" class="form-control" id="heart_rate" name="heart_rate" min="0" max="300">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="temperature" class="form-label">Temperature (°F)</label>
                            <input type="number" class="form-control" id="temperature" name="temperature" step="0.1" min="90" max="110">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="weight" class="form-label">Weight (lbs)</label>
                            <input type="number" class="form-control" id="weight" name="weight" step="0.1" min="0" max="1000">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="height" class="form-label">Height (inches)</label>
                            <input type="number" class="form-control" id="height" name="height" step="0.1" min="0" max="100">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <!-- Prescriptions -->
                    <div class="mb-3">
                        <h6>Prescriptions</h6>
                        <div id="prescriptions-container">
                            <div class="prescription-item row mb-2">
                                <div class="col-md-3">
                                    <select class="form-control" name="medicines[0][medicine_id]">
                                        <option value="">Select Medicine</option>
                                        <?php foreach ($medicines as $medicine): ?>
                                        <option value="<?php echo $medicine['medicine_id']; ?>"><?php echo htmlspecialchars($medicine['name'] . ' - ' . $medicine['strength']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="medicines[0][dosage]" placeholder="Dosage">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="medicines[0][frequency]" placeholder="Frequency">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" name="medicines[0][duration]" placeholder="Duration">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control" name="medicines[0][quantity]" placeholder="Quantity" min="0">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePrescription(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addPrescription()">
                            <i class="fas fa-plus me-1"></i>Add Medicine
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Medical Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Medical Record Modal -->
<div class="modal fade" id="editRecordModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Medical Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_record">
                    <input type="hidden" name="record_id" id="edit_record_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_diagnosis" class="form-label">Diagnosis *</label>
                            <input type="text" class="form-control" id="edit_diagnosis" name="diagnosis" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_symptoms" class="form-label">Symptoms</label>
                            <input type="text" class="form-control" id="edit_symptoms" name="symptoms">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_prescription" class="form-label">Prescription</label>
                            <textarea class="form-control" id="edit_prescription" name="prescription" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_lab_tests" class="form-label">Lab Tests</label>
                            <textarea class="form-control" id="edit_lab_tests" name="lab_tests" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <!-- Vital Signs -->
                    <div class="row">
                        <div class="col-12 mb-3">
                            <h6>Vital Signs</h6>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="edit_bp_systolic" class="form-label">BP Systolic</label>
                            <input type="number" class="form-control" id="edit_bp_systolic" name="bp_systolic" min="0" max="300">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="edit_bp_diastolic" class="form-label">BP Diastolic</label>
                            <input type="number" class="form-control" id="edit_bp_diastolic" name="bp_diastolic" min="0" max="200">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="edit_heart_rate" class="form-label">Heart Rate</label>
                            <input type="number" class="form-control" id="edit_heart_rate" name="heart_rate" min="0" max="300">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="edit_temperature" class="form-label">Temperature (°F)</label>
                            <input type="number" class="form-control" id="edit_temperature" name="temperature" step="0.1" min="90" max="110">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="edit_weight" class="form-label">Weight (lbs)</label>
                            <input type="number" class="form-control" id="edit_weight" name="weight" step="0.1" min="0" max="1000">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="edit_height" class="form-label">Height (inches)</label>
                            <input type="number" class="form-control" id="edit_height" name="height" step="0.1" min="0" max="100">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="edit_notes" name="notes" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_follow_up_date" class="form-label">Follow-up Date</label>
                            <input type="date" class="form-control" id="edit_follow_up_date" name="follow_up_date">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Medical Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Medical Record Modal -->
<div class="modal fade" id="deleteRecordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Medical Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_record">
                    <input type="hidden" name="record_id" id="delete_record_id">
                    
                    <p>Are you sure you want to delete this medical record?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Medical Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let prescriptionCount = 1;

function addPrescription() {
    const container = document.getElementById('prescriptions-container');
    const newPrescription = document.createElement('div');
    newPrescription.className = 'prescription-item row mb-2';
    newPrescription.innerHTML = `
        <div class="col-md-3">
            <select class="form-control" name="medicines[${prescriptionCount}][medicine_id]">
                <option value="">Select Medicine</option>
                <?php foreach ($medicines as $medicine): ?>
                <option value="<?php echo $medicine['medicine_id']; ?>"><?php echo htmlspecialchars($medicine['name'] . ' - ' . $medicine['strength']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control" name="medicines[${prescriptionCount}][dosage]" placeholder="Dosage">
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control" name="medicines[${prescriptionCount}][frequency]" placeholder="Frequency">
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control" name="medicines[${prescriptionCount}][duration]" placeholder="Duration">
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control" name="medicines[${prescriptionCount}][quantity]" placeholder="Quantity" min="0">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePrescription(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(newPrescription);
    prescriptionCount++;
}

function removePrescription(button) {
    button.closest('.prescription-item').remove();
}

function viewRecord(recordId) {
    // Implement view record functionality
    window.location.href = 'record_details.php?id=' + recordId;
}

function editRecord(recordId) {
    // Fetch record data and populate edit form
    fetch('ajax/get_medical_record.php?id=' + recordId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const record = data.record;
                document.getElementById('edit_record_id').value = record.record_id;
                document.getElementById('edit_diagnosis').value = record.diagnosis;
                document.getElementById('edit_symptoms').value = record.symptoms || '';
                document.getElementById('edit_prescription').value = record.prescription || '';
                document.getElementById('edit_lab_tests').value = record.lab_tests || '';
                document.getElementById('edit_notes').value = record.notes || '';
                document.getElementById('edit_follow_up_date').value = record.follow_up_date || '';
                
                // Parse vital signs
                if (record.vital_signs) {
                    const vitals = JSON.parse(record.vital_signs);
                    document.getElementById('edit_bp_systolic').value = vitals.bp_systolic || '';
                    document.getElementById('edit_bp_diastolic').value = vitals.bp_diastolic || '';
                    document.getElementById('edit_heart_rate').value = vitals.heart_rate || '';
                    document.getElementById('edit_temperature').value = vitals.temperature || '';
                    document.getElementById('edit_weight').value = vitals.weight || '';
                    document.getElementById('edit_height').value = vitals.height || '';
                }
                
                new bootstrap.Modal(document.getElementById('editRecordModal')).show();
            } else {
                alert('Error loading medical record data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading medical record data');
        });
}

function deleteRecord(recordId) {
    document.getElementById('delete_record_id').value = recordId;
    new bootstrap.Modal(document.getElementById('deleteRecordModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
