<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Pharmacy Management';

$pdo = getDB();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ajaxSuccess = true;
    $ajaxMessage = '';
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_medicine':
                $name = sanitizeInput($_POST['name']);
                $generic_name = sanitizeInput($_POST['generic_name']);
                $manufacturer = sanitizeInput($_POST['manufacturer']);
                $category = sanitizeInput($_POST['category']);
                $dosage_form = sanitizeInput($_POST['dosage_form']);
                $strength = sanitizeInput($_POST['strength']);
                $unit_price = (float)$_POST['unit_price'];
                $stock_quantity = (int)$_POST['stock_quantity'];
                $min_stock_level = (int)$_POST['min_stock_level'];
                $expiry_date = $_POST['expiry_date'] ?: null;
                
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO medicines (name, generic_name, manufacturer, category, dosage_form, 
                                             strength, unit_price, stock_quantity, min_stock_level, expiry_date) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $name, $generic_name, $manufacturer, $category, $dosage_form,
                        $strength, $unit_price, $stock_quantity, $min_stock_level, $expiry_date
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Add Medicine', "Added medicine: $name");
                    setFlashMessage('success', 'Medicine added successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error adding medicine: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'update_medicine':
                $medicine_id = $_POST['medicine_id'];
                $name = sanitizeInput($_POST['name']);
                $generic_name = sanitizeInput($_POST['generic_name']);
                $manufacturer = sanitizeInput($_POST['manufacturer']);
                $category = sanitizeInput($_POST['category']);
                $dosage_form = sanitizeInput($_POST['dosage_form']);
                $strength = sanitizeInput($_POST['strength']);
                $unit_price = (float)$_POST['unit_price'];
                $stock_quantity = (int)$_POST['stock_quantity'];
                $min_stock_level = (int)$_POST['min_stock_level'];
                $expiry_date = $_POST['expiry_date'] ?: null;
                $status = $_POST['status'];
                
                try {
                    $stmt = $pdo->prepare("
                        UPDATE medicines SET name = ?, generic_name = ?, manufacturer = ?, category = ?, 
                                           dosage_form = ?, strength = ?, unit_price = ?, stock_quantity = ?, 
                                           min_stock_level = ?, expiry_date = ?, status = ?, updated_at = NOW()
                        WHERE medicine_id = ?
                    ");
                    $stmt->execute([
                        $name, $generic_name, $manufacturer, $category, $dosage_form,
                        $strength, $unit_price, $stock_quantity, $min_stock_level, $expiry_date, $status, $medicine_id
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Update Medicine', "Updated medicine: $name");
                    setFlashMessage('success', 'Medicine updated successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error updating medicine: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'update_stock':
                $medicine_id = $_POST['medicine_id'];
                $quantity_change = (int)$_POST['quantity_change'];
                $reason = sanitizeInput($_POST['reason']);
                
                try {
                    // Get current stock
                    $stmt = $pdo->prepare("SELECT stock_quantity FROM medicines WHERE medicine_id = ?");
                    $stmt->execute([$medicine_id]);
                    $current_stock = $stmt->fetchColumn();
                    
                    $new_stock = $current_stock + $quantity_change;
                    
                    if ($new_stock < 0) {
                        setFlashMessage('error', 'Insufficient stock! Cannot reduce below zero.');
                    } else {
                        $stmt = $pdo->prepare("
                            UPDATE medicines SET stock_quantity = ?, updated_at = NOW() 
                            WHERE medicine_id = ?
                        ");
                        $stmt->execute([$new_stock, $medicine_id]);
                        
                        logActivity($_SESSION['user_id'], 'Update Stock', "Updated stock for medicine ID: $medicine_id. Change: $quantity_change. Reason: $reason");
                        setFlashMessage('success', 'Stock updated successfully!');
                    }
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error updating stock: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'delete_medicine':
                $medicine_id = $_POST['medicine_id'];
                
                try {
                    // Check if medicine is used in prescriptions
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM prescriptions WHERE medicine_id = ?");
                    $stmt->execute([$medicine_id]);
                    $prescription_count = $stmt->fetchColumn();
                    
                    if ($prescription_count > 0) {
                        setFlashMessage('error', 'Cannot delete medicine that is used in prescriptions. Please deactivate instead.');
                    } else {
                        $stmt = $pdo->prepare("DELETE FROM medicines WHERE medicine_id = ?");
                        $stmt->execute([$medicine_id]);
                        
                        logActivity($_SESSION['user_id'], 'Delete Medicine', "Deleted medicine ID: $medicine_id");
                        setFlashMessage('success', 'Medicine deleted successfully!');
                    }
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error deleting medicine: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
        }
        
        if (isAjaxRequest()) {
            jsonResponse(['success' => $ajaxSuccess, 'message' => $ajaxMessage, 'redirect' => 'pharmacy.php']);
        } else {
            redirect('pharmacy.php');
        }
    }
}

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$low_stock = isset($_GET['low_stock']) ? true : false;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where_clause = '';
$params = [];

if (!empty($search) || !empty($category_filter) || !empty($status_filter) || $low_stock) {
    $conditions = [];
    if (!empty($search)) {
        $conditions[] = "(m.name LIKE ? OR m.generic_name LIKE ? OR m.manufacturer LIKE ?)";
        $search_term = "%$search%";
        $params = array_merge($params, [$search_term, $search_term, $search_term]);
    }
    if (!empty($category_filter)) {
        $conditions[] = "m.category = ?";
        $params[] = $category_filter;
    }
    if (!empty($status_filter)) {
        $conditions[] = "m.status = ?";
        $params[] = $status_filter;
    }
    if ($low_stock) {
        $conditions[] = "m.stock_quantity <= m.min_stock_level";
    }
    $where_clause = "WHERE " . implode(' AND ', $conditions);
}

// Get total count
$count_sql = "SELECT COUNT(*) FROM medicines m $where_clause";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_medicines = $stmt->fetchColumn();
$total_pages = ceil($total_medicines / $limit);

// Get medicines
$sql = "
    SELECT m.*, 
           CASE 
               WHEN m.stock_quantity <= m.min_stock_level THEN 'Low Stock'
               WHEN m.expiry_date IS NOT NULL AND m.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 'Expiring Soon'
               ELSE 'In Stock'
           END as stock_status
    FROM medicines m 
    $where_clause 
    ORDER BY m.name ASC 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$medicines = $stmt->fetchAll();

// Get categories for filter
$stmt = $pdo->query("SELECT DISTINCT category FROM medicines WHERE category IS NOT NULL ORDER BY category");
$categories = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Pharmacy Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMedicineModal">
                <i class="fas fa-plus me-2"></i>Add Medicine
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
                            <input type="text" class="form-control" name="search" placeholder="Search medicines..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category']; ?>" <?php echo $category_filter == $category['category'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['category']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="status">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="low_stock" id="low_stock" <?php echo $low_stock ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="low_stock">
                                Low Stock
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="pharmacy.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Medicines Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Medicines (<?php echo number_format($total_medicines); ?> total)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Generic Name</th>
                                <th>Category</th>
                                <th>Strength</th>
                                <th>Stock</th>
                                <th>Unit Price</th>
                                <th>Status</th>
                                <th>Expiry</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicines as $medicine): ?>
                            <tr>
                                <td>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($medicine['name']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($medicine['manufacturer']); ?></small>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($medicine['generic_name']); ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo htmlspecialchars($medicine['category']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($medicine['strength']); ?></td>
                                <td>
                                    <div>
                                        <span class="fw-bold"><?php echo $medicine['stock_quantity']; ?></span>
                                        <small class="text-muted">/ <?php echo $medicine['min_stock_level']; ?> min</small>
                                    </div>
                                    <?php if ($medicine['stock_status'] == 'Low Stock'): ?>
                                        <span class="badge bg-warning">Low Stock</span>
                                    <?php elseif ($medicine['stock_status'] == 'Expiring Soon'): ?>
                                        <span class="badge bg-danger">Expiring Soon</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">In Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td>$<?php echo number_format($medicine['unit_price'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $medicine['status'] == 'active' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($medicine['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($medicine['expiry_date']): ?>
                                        <?php 
                                        $expiry_date = new DateTime($medicine['expiry_date']);
                                        $today = new DateTime();
                                        $days_until_expiry = $today->diff($expiry_date)->days;
                                        
                                        if ($expiry_date < $today) {
                                            echo '<span class="text-danger">Expired</span>';
                                        } elseif ($days_until_expiry <= 30) {
                                            echo '<span class="text-warning">' . $days_until_expiry . ' days</span>';
                                        } else {
                                            echo formatDate($medicine['expiry_date']);
                                        }
                                        ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewMedicine('<?php echo $medicine['medicine_id']; ?>')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editMedicine('<?php echo $medicine['medicine_id']; ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success" onclick="updateStock('<?php echo $medicine['medicine_id']; ?>', '<?php echo htmlspecialchars($medicine['name']); ?>')" title="Update Stock">
                                            <i class="fas fa-boxes"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteMedicine('<?php echo $medicine['medicine_id']; ?>', '<?php echo htmlspecialchars($medicine['name']); ?>')" title="Delete">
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
                <nav aria-label="Medicines pagination">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category_filter); ?>&status=<?php echo urlencode($status_filter); ?>&low_stock=<?php echo $low_stock ? '1' : '0'; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Medicine Modal -->
<div class="modal fade" id="addMedicineModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Medicine</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_medicine">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Medicine Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="generic_name" class="form-label">Generic Name *</label>
                            <input type="text" class="form-control" id="generic_name" name="generic_name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="manufacturer" class="form-label">Manufacturer *</label>
                            <input type="text" class="form-control" id="manufacturer" name="manufacturer" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <input type="text" class="form-control" id="category" name="category" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dosage_form" class="form-label">Dosage Form *</label>
                            <select class="form-control" id="dosage_form" name="dosage_form" required>
                                <option value="">Select Dosage Form</option>
                                <option value="Tablet">Tablet</option>
                                <option value="Capsule">Capsule</option>
                                <option value="Syrup">Syrup</option>
                                <option value="Injection">Injection</option>
                                <option value="Cream">Cream</option>
                                <option value="Ointment">Ointment</option>
                                <option value="Drops">Drops</option>
                                <option value="Powder">Powder</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="strength" class="form-label">Strength *</label>
                            <input type="text" class="form-control" id="strength" name="strength" placeholder="e.g., 500mg" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="unit_price" class="form-label">Unit Price ($) *</label>
                            <input type="number" class="form-control" id="unit_price" name="unit_price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="min_stock_level" class="form-label">Min Stock Level *</label>
                            <input type="number" class="form-control" id="min_stock_level" name="min_stock_level" min="0" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="expiry_date" class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Medicine Modal -->
<div class="modal fade" id="editMedicineModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Medicine</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_medicine">
                    <input type="hidden" name="medicine_id" id="edit_medicine_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_name" class="form-label">Medicine Name *</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_generic_name" class="form-label">Generic Name *</label>
                            <input type="text" class="form-control" id="edit_generic_name" name="generic_name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_manufacturer" class="form-label">Manufacturer *</label>
                            <input type="text" class="form-control" id="edit_manufacturer" name="manufacturer" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_category" class="form-label">Category *</label>
                            <input type="text" class="form-control" id="edit_category" name="category" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_dosage_form" class="form-label">Dosage Form *</label>
                            <select class="form-control" id="edit_dosage_form" name="dosage_form" required>
                                <option value="">Select Dosage Form</option>
                                <option value="Tablet">Tablet</option>
                                <option value="Capsule">Capsule</option>
                                <option value="Syrup">Syrup</option>
                                <option value="Injection">Injection</option>
                                <option value="Cream">Cream</option>
                                <option value="Ointment">Ointment</option>
                                <option value="Drops">Drops</option>
                                <option value="Powder">Powder</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_strength" class="form-label">Strength *</label>
                            <input type="text" class="form-control" id="edit_strength" name="strength" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="edit_unit_price" class="form-label">Unit Price ($) *</label>
                            <input type="number" class="form-control" id="edit_unit_price" name="unit_price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit_stock_quantity" class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" id="edit_stock_quantity" name="stock_quantity" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="edit_min_stock_level" class="form-label">Min Stock Level *</label>
                            <input type="number" class="form-control" id="edit_min_stock_level" name="min_stock_level" min="0" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_expiry_date" class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" id="edit_expiry_date" name="expiry_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">Status *</label>
                            <select class="form-control" id="edit_status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Stock Modal -->
<div class="modal fade" id="updateStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_stock">
                    <input type="hidden" name="medicine_id" id="stock_medicine_id">
                    
                    <div class="mb-3">
                        <label for="quantity_change" class="form-label">Quantity Change *</label>
                        <input type="number" class="form-control" id="quantity_change" name="quantity_change" required>
                        <small class="form-text text-muted">Use positive numbers to add stock, negative numbers to reduce stock</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason *</label>
                        <input type="text" class="form-control" id="reason" name="reason" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Update Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Medicine Modal -->
<div class="modal fade" id="deleteMedicineModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Medicine</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_medicine">
                    <input type="hidden" name="medicine_id" id="delete_medicine_id">
                    
                    <p>Are you sure you want to delete this medicine?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewMedicine(medicineId) {
    // Implement view medicine functionality
    window.location.href = 'medicine_details.php?id=' + medicineId;
}

function editMedicine(medicineId) {
    // Fetch medicine data and populate edit form
    fetch('ajax/get_medicine.php?id=' + medicineId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const medicine = data.medicine;
                document.getElementById('edit_medicine_id').value = medicine.medicine_id;
                document.getElementById('edit_name').value = medicine.name;
                document.getElementById('edit_generic_name').value = medicine.generic_name;
                document.getElementById('edit_manufacturer').value = medicine.manufacturer;
                document.getElementById('edit_category').value = medicine.category;
                document.getElementById('edit_dosage_form').value = medicine.dosage_form;
                document.getElementById('edit_strength').value = medicine.strength;
                document.getElementById('edit_unit_price').value = medicine.unit_price;
                document.getElementById('edit_stock_quantity').value = medicine.stock_quantity;
                document.getElementById('edit_min_stock_level').value = medicine.min_stock_level;
                document.getElementById('edit_expiry_date').value = medicine.expiry_date || '';
                document.getElementById('edit_status').value = medicine.status;
                
                new bootstrap.Modal(document.getElementById('editMedicineModal')).show();
            } else {
                alert('Error loading medicine data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading medicine data');
        });
}

function updateStock(medicineId, medicineName) {
    document.getElementById('stock_medicine_id').value = medicineId;
    document.querySelector('#updateStockModal .modal-title').textContent = 'Update Stock - ' + medicineName;
    new bootstrap.Modal(document.getElementById('updateStockModal')).show();
}

function deleteMedicine(medicineId, medicineName) {
    document.getElementById('delete_medicine_id').value = medicineId;
    document.querySelector('#deleteMedicineModal .modal-body p').innerHTML = 
        `Are you sure you want to delete medicine <strong>${medicineName}</strong>?`;
    new bootstrap.Modal(document.getElementById('deleteMedicineModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
