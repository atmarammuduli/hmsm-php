<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Doctors';

$pdo = getDB();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ajaxSuccess = true;
    $ajaxMessage = '';
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_doctor':
                $name = sanitizeInput($_POST['name']);
                $specialization = sanitizeInput($_POST['specialization']);
                $department_id = $_POST['department_id'];
                $qualification = sanitizeInput($_POST['qualification']);
                $experience_years = (int)$_POST['experience_years'];
                $consultation_fee = (float)$_POST['consultation_fee'];
                $availability_days = isset($_POST['availability_days']) ? implode(',', $_POST['availability_days']) : '';
                $start_time = $_POST['start_time'];
                $end_time = $_POST['end_time'];
                $contact_number = sanitizeInput($_POST['contact_number']);
                $email = sanitizeInput($_POST['email']);
                
                // Generate doctor ID
                $doctor_id = generateDoctorId();
                
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO doctors (doctor_id, name, specialization, department_id, qualification, 
                                           experience_years, consultation_fee, availability_days, start_time, 
                                           end_time, contact_number, email) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $doctor_id, $name, $specialization, $department_id, $qualification,
                        $experience_years, $consultation_fee, $availability_days, $start_time,
                        $end_time, $contact_number, $email
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Add Doctor', "Added doctor: $name ($doctor_id)");
                    setFlashMessage('success', 'Doctor added successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error adding doctor: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'update_doctor':
                $doctor_id = $_POST['doctor_id'];
                $name = sanitizeInput($_POST['name']);
                $specialization = sanitizeInput($_POST['specialization']);
                $department_id = $_POST['department_id'];
                $qualification = sanitizeInput($_POST['qualification']);
                $experience_years = (int)$_POST['experience_years'];
                $consultation_fee = (float)$_POST['consultation_fee'];
                $availability_days = isset($_POST['availability_days']) ? implode(',', $_POST['availability_days']) : '';
                $start_time = $_POST['start_time'];
                $end_time = $_POST['end_time'];
                $contact_number = sanitizeInput($_POST['contact_number']);
                $email = sanitizeInput($_POST['email']);
                $status = $_POST['status'];
                
                try {
                    $stmt = $pdo->prepare("
                        UPDATE doctors SET name = ?, specialization = ?, department_id = ?, qualification = ?, 
                                          experience_years = ?, consultation_fee = ?, availability_days = ?, 
                                          start_time = ?, end_time = ?, contact_number = ?, email = ?, 
                                          status = ?, updated_at = NOW()
                        WHERE doctor_id = ?
                    ");
                    $stmt->execute([
                        $name, $specialization, $department_id, $qualification,
                        $experience_years, $consultation_fee, $availability_days, $start_time,
                        $end_time, $contact_number, $email, $status, $doctor_id
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Update Doctor', "Updated doctor: $name ($doctor_id)");
                    setFlashMessage('success', 'Doctor updated successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error updating doctor: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'delete_doctor':
                $doctor_id = $_POST['doctor_id'];
                
                try {
                    // Check if doctor has appointments
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status != 'cancelled'");
                    $stmt->execute([$doctor_id]);
                    $appointment_count = $stmt->fetchColumn();
                    
                    if ($appointment_count > 0) {
                        setFlashMessage('error', 'Cannot delete doctor with active appointments. Please cancel appointments first.');
                    } else {
                        $stmt = $pdo->prepare("DELETE FROM doctors WHERE doctor_id = ?");
                        $stmt->execute([$doctor_id]);
                        
                        logActivity($_SESSION['user_id'], 'Delete Doctor', "Deleted doctor: $doctor_id");
                        setFlashMessage('success', 'Doctor deleted successfully!');
                    }
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error deleting doctor: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
        }
        
        if (isAjaxRequest()) {
            jsonResponse(['success' => $ajaxSuccess, 'message' => $ajaxMessage, 'redirect' => 'doctors.php']);
        } else {
            redirect('doctors.php');
        }
    }
}

// Get departments for dropdown
$stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
$departments = $stmt->fetchAll();

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$department_filter = isset($_GET['department']) ? (int)$_GET['department'] : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where_clause = '';
$params = [];

if (!empty($search) || $department_filter > 0) {
    $conditions = [];
    if (!empty($search)) {
        $conditions[] = "(d.name LIKE ? OR d.specialization LIKE ? OR d.contact_number LIKE ?)";
        $search_term = "%$search%";
        $params = array_merge($params, [$search_term, $search_term, $search_term]);
    }
    if ($department_filter > 0) {
        $conditions[] = "d.department_id = ?";
        $params[] = $department_filter;
    }
    $where_clause = "WHERE " . implode(' AND ', $conditions);
}

// Get total count
$count_sql = "SELECT COUNT(*) FROM doctors d $where_clause";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_doctors = $stmt->fetchColumn();
$total_pages = ceil($total_doctors / $limit);

// Get doctors
$sql = "
    SELECT d.*, dept.name as department_name,
           (SELECT COUNT(*) FROM appointments WHERE doctor_id = d.doctor_id AND appointment_date >= CURDATE()) as upcoming_appointments
    FROM doctors d 
    LEFT JOIN departments dept ON d.department_id = dept.id
    $where_clause 
    ORDER BY d.created_at DESC 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Doctors</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                <i class="fas fa-plus me-2"></i>Add New Doctor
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
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search by name, specialization, or contact..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="department">
                            <option value="">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>" <?php echo $department_filter == $dept['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dept['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="doctors.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Doctors Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Doctors (<?php echo number_format($total_doctors); ?> total)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Doctor ID</th>
                                <th>Name</th>
                                <th>Specialization</th>
                                <th>Department</th>
                                <th>Experience</th>
                                <th>Consultation Fee</th>
                                <th>Availability</th>
                                <th>Upcoming Appointments</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $doctor): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary"><?php echo htmlspecialchars($doctor['doctor_id']); ?></span>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($doctor['name']); ?></div>
                                        <?php if ($doctor['email']): ?>
                                            <small class="text-muted"><?php echo htmlspecialchars($doctor['email']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                                <td>
                                    <?php if ($doctor['department_name']): ?>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($doctor['department_name']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $doctor['experience_years']; ?> years</td>
                                <td>$<?php echo number_format($doctor['consultation_fee'], 2); ?></td>
                                <td>
                                    <?php if ($doctor['availability_days']): ?>
                                        <small><?php echo str_replace(',', ', ', $doctor['availability_days']); ?></small><br>
                                        <small class="text-muted"><?php echo date('g:i A', strtotime($doctor['start_time'])); ?> - <?php echo date('g:i A', strtotime($doctor['end_time'])); ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-warning"><?php echo $doctor['upcoming_appointments']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $doctor['status'] == 'active' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($doctor['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewDoctor('<?php echo $doctor['doctor_id']; ?>')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editDoctor('<?php echo $doctor['doctor_id']; ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteDoctor('<?php echo $doctor['doctor_id']; ?>', '<?php echo htmlspecialchars($doctor['name']); ?>')" title="Delete">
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
                <nav aria-label="Doctors pagination">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&department=<?php echo $department_filter; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Doctor Modal -->
<div class="modal fade" id="addDoctorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Doctor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_doctor">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="specialization" class="form-label">Specialization *</label>
                            <input type="text" class="form-control" id="specialization" name="specialization" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="department_id" class="form-label">Department *</label>
                            <select class="form-control" id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="qualification" class="form-label">Qualification *</label>
                            <input type="text" class="form-control" id="qualification" name="qualification" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="experience_years" class="form-label">Experience (Years) *</label>
                            <input type="number" class="form-control" id="experience_years" name="experience_years" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="consultation_fee" class="form-label">Consultation Fee ($) *</label>
                            <input type="number" class="form-control" id="consultation_fee" name="consultation_fee" step="0.01" min="0" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Time *</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">End Time *</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Available Days *</label>
                        <div class="row">
                            <?php 
                            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            foreach ($days as $day): 
                            ?>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="availability_days[]" value="<?php echo $day; ?>" id="day_<?php echo $day; ?>">
                                    <label class="form-check-label" for="day_<?php echo $day; ?>">
                                        <?php echo ucfirst($day); ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contact_number" class="form-label">Contact Number *</label>
                            <input type="tel" class="form-control" id="contact_number" name="contact_number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Doctor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Doctor Modal -->
<div class="modal fade" id="editDoctorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Doctor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_doctor">
                    <input type="hidden" name="doctor_id" id="edit_doctor_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_specialization" class="form-label">Specialization *</label>
                            <input type="text" class="form-control" id="edit_specialization" name="specialization" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_department_id" class="form-label">Department *</label>
                            <select class="form-control" id="edit_department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_qualification" class="form-label">Qualification *</label>
                            <input type="text" class="form-control" id="edit_qualification" name="qualification" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_experience_years" class="form-label">Experience (Years) *</label>
                            <input type="number" class="form-control" id="edit_experience_years" name="experience_years" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_consultation_fee" class="form-label">Consultation Fee ($) *</label>
                            <input type="number" class="form-control" id="edit_consultation_fee" name="consultation_fee" step="0.01" min="0" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_start_time" class="form-label">Start Time *</label>
                            <input type="time" class="form-control" id="edit_start_time" name="start_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_end_time" class="form-label">End Time *</label>
                            <input type="time" class="form-control" id="edit_end_time" name="end_time" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Available Days *</label>
                        <div class="row">
                            <?php 
                            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            foreach ($days as $day): 
                            ?>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="availability_days[]" value="<?php echo $day; ?>" id="edit_day_<?php echo $day; ?>">
                                    <label class="form-check-label" for="edit_day_<?php echo $day; ?>">
                                        <?php echo ucfirst($day); ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_contact_number" class="form-label">Contact Number *</label>
                            <input type="tel" class="form-control" id="edit_contact_number" name="contact_number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status *</label>
                        <select class="form-control" id="edit_status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Doctor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Doctor Modal -->
<div class="modal fade" id="deleteDoctorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Doctor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_doctor">
                    <input type="hidden" name="doctor_id" id="delete_doctor_id">
                    
                    <p>Are you sure you want to delete this doctor?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Doctor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewDoctor(doctorId) {
    // Implement view doctor functionality
    window.location.href = 'doctor_details.php?id=' + doctorId;
}

function editDoctor(doctorId) {
    // Fetch doctor data and populate edit form
    fetch('ajax/get_doctor.php?id=' + doctorId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const doctor = data.doctor;
                document.getElementById('edit_doctor_id').value = doctor.doctor_id;
                document.getElementById('edit_name').value = doctor.name;
                document.getElementById('edit_specialization').value = doctor.specialization;
                document.getElementById('edit_department_id').value = doctor.department_id || '';
                document.getElementById('edit_qualification').value = doctor.qualification;
                document.getElementById('edit_experience_years').value = doctor.experience_years;
                document.getElementById('edit_consultation_fee').value = doctor.consultation_fee;
                document.getElementById('edit_start_time').value = doctor.start_time;
                document.getElementById('edit_end_time').value = doctor.end_time;
                document.getElementById('edit_contact_number').value = doctor.contact_number;
                document.getElementById('edit_email').value = doctor.email;
                document.getElementById('edit_status').value = doctor.status;
                
                // Set availability days
                const availabilityDays = doctor.availability_days ? doctor.availability_days.split(',') : [];
                document.querySelectorAll('input[name="availability_days[]"]').forEach(checkbox => {
                    checkbox.checked = availabilityDays.includes(checkbox.value);
                });
                
                new bootstrap.Modal(document.getElementById('editDoctorModal')).show();
            } else {
                alert('Error loading doctor data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading doctor data');
        });
}

function deleteDoctor(doctorId, doctorName) {
    document.getElementById('delete_doctor_id').value = doctorId;
    document.querySelector('#deleteDoctorModal .modal-body p').innerHTML = 
        `Are you sure you want to delete doctor <strong>${doctorName}</strong>?`;
    new bootstrap.Modal(document.getElementById('deleteDoctorModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
