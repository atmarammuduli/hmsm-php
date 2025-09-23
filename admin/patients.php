<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Patients';

$pdo = getDB();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ajaxSuccess = true;
    $ajaxMessage = '';
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_patient':
                $name = sanitizeInput($_POST['name']);
                $dob = $_POST['date_of_birth'];
                $gender = $_POST['gender'];
                $contact = sanitizeInput($_POST['contact_number']);
                $email = sanitizeInput($_POST['email']);
                $address = sanitizeInput($_POST['address']);
                $emergency_contact = sanitizeInput($_POST['emergency_contact']);
                $emergency_contact_name = sanitizeInput($_POST['emergency_contact_name']);
                $blood_group = $_POST['blood_group'];
                $medical_history = sanitizeInput($_POST['medical_history']);
                $allergies = sanitizeInput($_POST['allergies']);
                
                // Generate patient ID
                $patient_id = generatePatientId();
                
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO patients (patient_id, name, date_of_birth, gender, contact_number, email, address, 
                                            emergency_contact, emergency_contact_name, blood_group, medical_history, allergies) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $patient_id, $name, $dob, $gender, $contact, $email, $address,
                        $emergency_contact, $emergency_contact_name, $blood_group, $medical_history, $allergies
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Add Patient', "Added patient: $name ($patient_id)");
                    setFlashMessage('success', 'Patient added successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error adding patient: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'update_patient':
                $patient_id = $_POST['patient_id'];
                $name = sanitizeInput($_POST['name']);
                $dob = $_POST['date_of_birth'];
                $gender = $_POST['gender'];
                $contact = sanitizeInput($_POST['contact_number']);
                $email = sanitizeInput($_POST['email']);
                $address = sanitizeInput($_POST['address']);
                $emergency_contact = sanitizeInput($_POST['emergency_contact']);
                $emergency_contact_name = sanitizeInput($_POST['emergency_contact_name']);
                $blood_group = $_POST['blood_group'];
                $medical_history = sanitizeInput($_POST['medical_history']);
                $allergies = sanitizeInput($_POST['allergies']);
                
                try {
                    $stmt = $pdo->prepare("
                        UPDATE patients SET name = ?, date_of_birth = ?, gender = ?, contact_number = ?, 
                                          email = ?, address = ?, emergency_contact = ?, emergency_contact_name = ?, 
                                          blood_group = ?, medical_history = ?, allergies = ?, updated_at = NOW()
                        WHERE patient_id = ?
                    ");
                    $stmt->execute([
                        $name, $dob, $gender, $contact, $email, $address,
                        $emergency_contact, $emergency_contact_name, $blood_group, $medical_history, $allergies, $patient_id
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Update Patient', "Updated patient: $name ($patient_id)");
                    setFlashMessage('success', 'Patient updated successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error updating patient: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'delete_patient':
                $patient_id = $_POST['patient_id'];
                
                try {
                    // Check if patient has appointments or medical records
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ?");
                    $stmt->execute([$patient_id]);
                    $appointment_count = $stmt->fetchColumn();
                    
                    if ($appointment_count > 0) {
                        setFlashMessage('error', 'Cannot delete patient with existing appointments. Please cancel appointments first.');
                    } else {
                        $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
                        $stmt->execute([$patient_id]);
                        
                        logActivity($_SESSION['user_id'], 'Delete Patient', "Deleted patient: $patient_id");
                        setFlashMessage('success', 'Patient deleted successfully!');
                    }
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error deleting patient: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
        }
        
        if (isAjaxRequest()) {
            jsonResponse(['success' => $ajaxSuccess, 'message' => $ajaxMessage, 'redirect' => 'patients.php']);
        } else {
            redirect('patients.php');
        }
    }
}

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where_clause = '';
$params = [];

if (!empty($search)) {
    $where_clause = "WHERE p.name LIKE ? OR p.patient_id LIKE ? OR p.contact_number LIKE ?";
    $search_term = "%$search%";
    $params = [$search_term, $search_term, $search_term];
}

// Get total count
$count_sql = "SELECT COUNT(*) FROM patients p $where_clause";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_patients = $stmt->fetchColumn();
$total_pages = ceil($total_patients / $limit);

// Get patients
$sql = "
    SELECT p.*, 
           (SELECT COUNT(*) FROM appointments WHERE patient_id = p.patient_id) as appointment_count,
           (SELECT COUNT(*) FROM medical_records WHERE patient_id = p.patient_id) as record_count
    FROM patients p 
    $where_clause 
    ORDER BY p.created_at DESC 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$patients = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Patients</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPatientModal">
                <i class="fas fa-plus me-2"></i>Add New Patient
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
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search by name, patient ID, or contact number..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="patients.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Patients Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Patients (<?php echo number_format($total_patients); ?> total)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Date of Birth</th>
                                <th>Gender</th>
                                <th>Contact</th>
                                <th>Blood Group</th>
                                <th>Appointments</th>
                                <th>Records</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patients as $patient): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary"><?php echo htmlspecialchars($patient['patient_id']); ?></span>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($patient['name']); ?></div>
                                        <?php if ($patient['email']): ?>
                                            <small class="text-muted"><?php echo htmlspecialchars($patient['email']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo formatDate($patient['date_of_birth']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $patient['gender'] == 'male' ? 'primary' : ($patient['gender'] == 'female' ? 'danger' : 'secondary'); ?>">
                                        <?php echo ucfirst($patient['gender']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($patient['contact_number']); ?></td>
                                <td>
                                    <?php if ($patient['blood_group']): ?>
                                        <span class="badge bg-info"><?php echo $patient['blood_group']; ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-warning"><?php echo $patient['appointment_count']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?php echo $patient['record_count']; ?></span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewPatient('<?php echo $patient['patient_id']; ?>')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editPatient('<?php echo $patient['patient_id']; ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deletePatient('<?php echo $patient['patient_id']; ?>', '<?php echo htmlspecialchars($patient['name']); ?>')" title="Delete">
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
                <nav aria-label="Patients pagination">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Patient Modal -->
<div class="modal fade" id="addPatientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_patient">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth *</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender *</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="contact_number" class="form-label">Contact Number *</label>
                            <input type="tel" class="form-control" id="contact_number" name="contact_number" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="blood_group" class="form-label">Blood Group</label>
                            <select class="form-control" id="blood_group" name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact" class="form-label">Emergency Contact Number</label>
                            <input type="tel" class="form-control" id="emergency_contact" name="emergency_contact">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="emergency_contact_name" class="form-label">Emergency Contact Name</label>
                            <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="medical_history" class="form-label">Medical History</label>
                            <textarea class="form-control" id="medical_history" name="medical_history" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="allergies" class="form-label">Allergies</label>
                            <textarea class="form-control" id="allergies" name="allergies" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Patient</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Patient Modal -->
<div class="modal fade" id="editPatientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_patient">
                    <input type="hidden" name="patient_id" id="edit_patient_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_date_of_birth" class="form-label">Date of Birth *</label>
                            <input type="date" class="form-control" id="edit_date_of_birth" name="date_of_birth" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_gender" class="form-label">Gender *</label>
                            <select class="form-control" id="edit_gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_contact_number" class="form-label">Contact Number *</label>
                            <input type="tel" class="form-control" id="edit_contact_number" name="contact_number" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="edit_email" name="email">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_blood_group" class="form-label">Blood Group</label>
                            <select class="form-control" id="edit_blood_group" name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_address" class="form-label">Address</label>
                        <textarea class="form-control" id="edit_address" name="address" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_emergency_contact" class="form-label">Emergency Contact Number</label>
                            <input type="tel" class="form-control" id="edit_emergency_contact" name="emergency_contact">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_emergency_contact_name" class="form-label">Emergency Contact Name</label>
                            <input type="text" class="form-control" id="edit_emergency_contact_name" name="emergency_contact_name">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_medical_history" class="form-label">Medical History</label>
                            <textarea class="form-control" id="edit_medical_history" name="medical_history" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_allergies" class="form-label">Allergies</label>
                            <textarea class="form-control" id="edit_allergies" name="allergies" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Patient</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Patient Modal -->
<div class="modal fade" id="deletePatientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_patient">
                    <input type="hidden" name="patient_id" id="delete_patient_id">
                    
                    <p>Are you sure you want to delete this patient?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Patient</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewPatient(patientId) {
    // Implement view patient functionality
    window.location.href = 'patient_details.php?id=' + patientId;
}

function editPatient(patientId) {
    // Fetch patient data and populate edit form
    fetch('ajax/get_patient.php?id=' + patientId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const patient = data.patient;
                document.getElementById('edit_patient_id').value = patient.patient_id;
                document.getElementById('edit_name').value = patient.name;
                document.getElementById('edit_date_of_birth').value = patient.date_of_birth;
                document.getElementById('edit_gender').value = patient.gender;
                document.getElementById('edit_contact_number').value = patient.contact_number;
                document.getElementById('edit_email').value = patient.email || '';
                document.getElementById('edit_blood_group').value = patient.blood_group || '';
                document.getElementById('edit_address').value = patient.address || '';
                document.getElementById('edit_emergency_contact').value = patient.emergency_contact || '';
                document.getElementById('edit_emergency_contact_name').value = patient.emergency_contact_name || '';
                document.getElementById('edit_medical_history').value = patient.medical_history || '';
                document.getElementById('edit_allergies').value = patient.allergies || '';
                
                new bootstrap.Modal(document.getElementById('editPatientModal')).show();
            } else {
                alert('Error loading patient data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading patient data');
        });
}

function deletePatient(patientId, patientName) {
    document.getElementById('delete_patient_id').value = patientId;
    document.querySelector('#deletePatientModal .modal-body p').innerHTML = 
        `Are you sure you want to delete patient <strong>${patientName}</strong>?`;
    new bootstrap.Modal(document.getElementById('deletePatientModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
