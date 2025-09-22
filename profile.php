<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$page_title = 'Profile';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Profile</h1>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <p class="mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?></p>
                <p class="mb-0"><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role'] ?? ''); ?></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
require_once 'includes/header.php';
require_once 'config/database.php';

$page_title = 'Profile';

$pdo = getDB();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    // Validate name
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
    }
    
    // Check if email is already taken by another user
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        $errors[] = 'Email is already taken by another user';
    }
    
    // Validate password change
    if (!empty($new_password)) {
        if (empty($current_password)) {
            $errors[] = 'Current password is required to change password';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            if (!verifyPassword($current_password, $user['password'])) {
                $errors[] = 'Current password is incorrect';
            }
        }
        
        if ($new_password !== $confirm_password) {
            $errors[] = 'New password and confirm password do not match';
        }
        
        if (strlen($new_password) < 6) {
            $errors[] = 'New password must be at least 6 characters long';
        }
    }
    
    if (empty($errors)) {
        try {
            // Update user information
            if (!empty($new_password)) {
                $hashed_password = hashPassword($new_password);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$name, $email, $hashed_password, $_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$name, $email, $_SESSION['user_id']]);
            }
            
            // Update session
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            
            logActivity($_SESSION['user_id'], 'Update Profile', 'Updated profile information');
            setFlashMessage('success', 'Profile updated successfully!');
            
            redirect('profile.php');
        } catch (Exception $e) {
            setFlashMessage('error', 'Error updating profile: ' . $e->getMessage());
        }
    } else {
        $error_message = implode('<br>', $errors);
        setFlashMessage('error', $error_message);
    }
}

// Get current user information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get role-specific information
$role_info = null;
if (hasRole('patient')) {
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $role_info = $stmt->fetch();
} elseif (hasRole('doctor')) {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $role_info = $stmt->fetch();
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0">Profile Settings</h1>
        <p class="text-muted">Manage your account information and preferences</p>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" readonly>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($user['status']); ?>" readonly>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="created_at" class="form-label">Member Since</label>
                            <input type="text" class="form-control" value="<?php echo formatDate($user['created_at']); ?>" readonly>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Change Password</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                            <small class="form-text text-muted">Leave blank to keep current password</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password">
                            <small class="form-text text-muted">Minimum 6 characters</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-circle">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                    <h5 class="mt-3"><?php echo htmlspecialchars($user['name']); ?></h5>
                    <p class="text-muted"><?php echo ucfirst($user['role']); ?></p>
                </div>
                
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Email</span>
                        <span class="text-muted"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Role</span>
                        <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Status</span>
                        <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>">
                            <?php echo ucfirst($user['status']); ?>
                        </span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Member Since</span>
                        <span class="text-muted"><?php echo formatDate($user['created_at']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($role_info): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><?php echo ucfirst($user['role']); ?> Information</h5>
            </div>
            <div class="card-body">
                <?php if (hasRole('patient')): ?>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Patient ID</span>
                            <span class="fw-bold text-primary"><?php echo htmlspecialchars($role_info['patient_id']); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Date of Birth</span>
                            <span class="text-muted"><?php echo formatDate($role_info['date_of_birth']); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Gender</span>
                            <span class="text-muted"><?php echo ucfirst($role_info['gender']); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Blood Group</span>
                            <span class="text-muted"><?php echo $role_info['blood_group'] ?: 'Not specified'; ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Contact</span>
                            <span class="text-muted"><?php echo htmlspecialchars($role_info['contact_number']); ?></span>
                        </div>
                    </div>
                <?php elseif (hasRole('doctor')): ?>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Doctor ID</span>
                            <span class="fw-bold text-primary"><?php echo htmlspecialchars($role_info['doctor_id']); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Specialization</span>
                            <span class="text-muted"><?php echo htmlspecialchars($role_info['specialization']); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Experience</span>
                            <span class="text-muted"><?php echo $role_info['experience_years']; ?> years</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Consultation Fee</span>
                            <span class="text-muted">$<?php echo number_format($role_info['consultation_fee'], 2); ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Status</span>
                            <span class="badge bg-<?php echo $role_info['status'] == 'active' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($role_info['status']); ?>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.avatar-circle {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin: 0 auto;
}
</style>

<?php require_once 'includes/footer.php'; ?>
