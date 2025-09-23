<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isLoggedIn() || !hasRole('admin')) {
    redirect('../login.php');
}

require_once '../includes/header.php';

$page_title = 'Billing Management';

$pdo = getDB();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ajaxSuccess = true;
    $ajaxMessage = '';
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_bill':
                $patient_id = $_POST['patient_id'];
                $appointment_id = $_POST['appointment_id'] ?: null;
                $consultation_fee = (float)$_POST['consultation_fee'];
                $medicine_cost = (float)$_POST['medicine_cost'];
                $lab_test_cost = (float)$_POST['lab_test_cost'];
                $other_charges = (float)$_POST['other_charges'];
                
                $total_amount = $consultation_fee + $medicine_cost + $lab_test_cost + $other_charges;
                
                // Generate bill ID
                $bill_id = generateBillId();
                
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO billing (bill_id, patient_id, appointment_id, consultation_fee, 
                                           medicine_cost, lab_test_cost, other_charges, total_amount, balance_amount) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $bill_id, $patient_id, $appointment_id, $consultation_fee,
                        $medicine_cost, $lab_test_cost, $other_charges, $total_amount, $total_amount
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Add Bill', "Added bill: $bill_id");
                    setFlashMessage('success', 'Bill created successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error creating bill: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'update_bill':
                $bill_id = $_POST['bill_id'];
                $consultation_fee = (float)$_POST['consultation_fee'];
                $medicine_cost = (float)$_POST['medicine_cost'];
                $lab_test_cost = (float)$_POST['lab_test_cost'];
                $other_charges = (float)$_POST['other_charges'];
                
                $total_amount = $consultation_fee + $medicine_cost + $lab_test_cost + $other_charges;
                
                try {
                    // Get current paid amount
                    $stmt = $pdo->prepare("SELECT paid_amount FROM billing WHERE bill_id = ?");
                    $stmt->execute([$bill_id]);
                    $current_paid = $stmt->fetchColumn();
                    
                    $balance_amount = $total_amount - $current_paid;
                    $payment_status = $balance_amount <= 0 ? 'paid' : ($current_paid > 0 ? 'partial' : 'pending');
                    
                    $stmt = $pdo->prepare("
                        UPDATE billing SET consultation_fee = ?, medicine_cost = ?, lab_test_cost = ?, 
                                          other_charges = ?, total_amount = ?, balance_amount = ?, 
                                          payment_status = ?, updated_at = NOW()
                        WHERE bill_id = ?
                    ");
                    $stmt->execute([
                        $consultation_fee, $medicine_cost, $lab_test_cost, $other_charges,
                        $total_amount, $balance_amount, $payment_status, $bill_id
                    ]);
                    
                    logActivity($_SESSION['user_id'], 'Update Bill', "Updated bill: $bill_id");
                    setFlashMessage('success', 'Bill updated successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error updating bill: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'add_payment':
                $bill_id = $_POST['bill_id'];
                $amount = (float)$_POST['amount'];
                $payment_method = $_POST['payment_method'];
                $transaction_id = sanitizeInput($_POST['transaction_id']);
                $notes = sanitizeInput($_POST['notes']);
                
                try {
                    // Add payment record
                    $stmt = $pdo->prepare("
                        INSERT INTO payments (bill_id, amount, payment_method, transaction_id, notes, created_by) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$bill_id, $amount, $payment_method, $transaction_id, $notes, $_SESSION['user_id']]);
                    
                    // Update bill
                    $stmt = $pdo->prepare("
                        UPDATE billing SET paid_amount = paid_amount + ?, 
                                          balance_amount = balance_amount - ?,
                                          payment_status = CASE 
                                              WHEN balance_amount - ? <= 0 THEN 'paid'
                                              WHEN paid_amount + ? > 0 THEN 'partial'
                                              ELSE 'pending'
                                          END,
                                          payment_date = CASE 
                                              WHEN balance_amount - ? <= 0 THEN NOW()
                                              ELSE payment_date
                                          END
                        WHERE bill_id = ?
                    ");
                    $stmt->execute([$amount, $amount, $amount, $amount, $amount, $bill_id]);
                    
                    logActivity($_SESSION['user_id'], 'Add Payment', "Added payment for bill: $bill_id");
                    setFlashMessage('success', 'Payment recorded successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error recording payment: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
                
            case 'delete_bill':
                $bill_id = $_POST['bill_id'];
                
                try {
                    // Delete payments first
                    $stmt = $pdo->prepare("DELETE FROM payments WHERE bill_id = ?");
                    $stmt->execute([$bill_id]);
                    
                    // Delete bill
                    $stmt = $pdo->prepare("DELETE FROM billing WHERE bill_id = ?");
                    $stmt->execute([$bill_id]);
                    
                    logActivity($_SESSION['user_id'], 'Delete Bill', "Deleted bill: $bill_id");
                    setFlashMessage('success', 'Bill deleted successfully!');
                } catch (Exception $e) {
                    $ajaxSuccess = false;
                    $ajaxMessage = 'Error deleting bill: ' . $e->getMessage();
                    setFlashMessage('error', $ajaxMessage);
                }
                break;
        }
        
        if (isAjaxRequest()) {
            jsonResponse(['success' => $ajaxSuccess, 'message' => $ajaxMessage, 'redirect' => 'billing.php']);
        } else {
            redirect('billing.php');
        }
    }
}

// Get patients and appointments for dropdowns
$stmt = $pdo->query("SELECT patient_id, name FROM patients ORDER BY name");
$patients = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT a.appointment_id, a.appointment_date, p.name as patient_name, d.name as doctor_name
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.patient_id 
    JOIN doctors d ON a.doctor_id = d.doctor_id 
    WHERE a.status = 'completed'
    ORDER BY a.appointment_date DESC
");
$appointments = $stmt->fetchAll();

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$patient_filter = isset($_GET['patient']) ? $_GET['patient'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Build query
$where_clause = '';
$params = [];

if (!empty($search) || !empty($status_filter) || !empty($patient_filter)) {
    $conditions = [];
    if (!empty($search)) {
        $conditions[] = "(p.name LIKE ? OR b.bill_id LIKE ?)";
        $search_term = "%$search%";
        $params = array_merge($params, [$search_term, $search_term]);
    }
    if (!empty($status_filter)) {
        $conditions[] = "b.payment_status = ?";
        $params[] = $status_filter;
    }
    if (!empty($patient_filter)) {
        $conditions[] = "b.patient_id = ?";
        $params[] = $patient_filter;
    }
    $where_clause = "WHERE " . implode(' AND ', $conditions);
}

// Get total count
$count_sql = "
    SELECT COUNT(*) 
    FROM billing b 
    JOIN patients p ON b.patient_id = p.patient_id 
    $where_clause
";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_bills = $stmt->fetchColumn();
$total_pages = ceil($total_bills / $limit);

// Get bills
$sql = "
    SELECT b.*, p.name as patient_name,
           (SELECT COUNT(*) FROM payments WHERE bill_id = b.bill_id) as payment_count
    FROM billing b 
    JOIN patients p ON b.patient_id = p.patient_id 
    $where_clause 
    ORDER BY b.created_at DESC 
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bills = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Billing Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBillModal">
                <i class="fas fa-plus me-2"></i>Create Bill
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
                            <input type="text" class="form-control" name="search" placeholder="Search bills..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="status">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="partial" <?php echo $status_filter == 'partial' ? 'selected' : ''; ?>>Partial</option>
                            <option value="paid" <?php echo $status_filter == 'paid' ? 'selected' : ''; ?>>Paid</option>
                        </select>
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
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                        <a href="billing.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Billing Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Bills (<?php echo number_format($total_bills); ?> total)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Bill ID</th>
                                <th>Patient</th>
                                <th>Total Amount</th>
                                <th>Paid Amount</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Payments</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bills as $bill): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary"><?php echo htmlspecialchars($bill['bill_id']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($bill['patient_name']); ?></td>
                                <td>
                                    <span class="fw-bold">$<?php echo number_format($bill['total_amount'], 2); ?></span>
                                </td>
                                <td>
                                    <span class="text-success">$<?php echo number_format($bill['paid_amount'], 2); ?></span>
                                </td>
                                <td>
                                    <span class="text-danger">$<?php echo number_format($bill['balance_amount'], 2); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $bill['payment_status'] == 'paid' ? 'success' : 
                                            ($bill['payment_status'] == 'partial' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($bill['payment_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo $bill['payment_count']; ?></span>
                                </td>
                                <td><?php echo formatDate($bill['created_at']); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewBill('<?php echo $bill['bill_id']; ?>')" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editBill('<?php echo $bill['bill_id']; ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success" onclick="addPayment('<?php echo $bill['bill_id']; ?>')" title="Add Payment">
                                            <i class="fas fa-credit-card"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteBill('<?php echo $bill['bill_id']; ?>')" title="Delete">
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
                <nav aria-label="Bills pagination">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>&patient=<?php echo urlencode($patient_filter); ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Bill Modal -->
<div class="modal fade" id="addBillModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Bill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_bill">
                    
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
                            <label for="appointment_id" class="form-label">Appointment (Optional)</label>
                            <select class="form-control" id="appointment_id" name="appointment_id">
                                <option value="">Select Appointment</option>
                                <?php foreach ($appointments as $appointment): ?>
                                <option value="<?php echo $appointment['appointment_id']; ?>">
                                    <?php echo htmlspecialchars($appointment['patient_name'] . ' - ' . $appointment['doctor_name'] . ' (' . formatDate($appointment['appointment_date']) . ')'); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="consultation_fee" class="form-label">Consultation Fee ($)</label>
                            <input type="number" class="form-control" id="consultation_fee" name="consultation_fee" step="0.01" min="0" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="medicine_cost" class="form-label">Medicine Cost ($)</label>
                            <input type="number" class="form-control" id="medicine_cost" name="medicine_cost" step="0.01" min="0" value="0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="lab_test_cost" class="form-label">Lab Test Cost ($)</label>
                            <input type="number" class="form-control" id="lab_test_cost" name="lab_test_cost" step="0.01" min="0" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="other_charges" class="form-label">Other Charges ($)</label>
                            <input type="number" class="form-control" id="other_charges" name="other_charges" step="0.01" min="0" value="0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong>Total Amount: $<span id="total_amount_display">0.00</span></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Bill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Bill Modal -->
<div class="modal fade" id="editBillModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Bill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_bill">
                    <input type="hidden" name="bill_id" id="edit_bill_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_consultation_fee" class="form-label">Consultation Fee ($)</label>
                            <input type="number" class="form-control" id="edit_consultation_fee" name="consultation_fee" step="0.01" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_medicine_cost" class="form-label">Medicine Cost ($)</label>
                            <input type="number" class="form-control" id="edit_medicine_cost" name="medicine_cost" step="0.01" min="0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_lab_test_cost" class="form-label">Lab Test Cost ($)</label>
                            <input type="number" class="form-control" id="edit_lab_test_cost" name="lab_test_cost" step="0.01" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_other_charges" class="form-label">Other Charges ($)</label>
                            <input type="number" class="form-control" id="edit_other_charges" name="other_charges" step="0.01" min="0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong>Total Amount: $<span id="edit_total_amount_display">0.00</span></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Bill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_payment">
                    <input type="hidden" name="bill_id" id="payment_bill_id">
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount ($) *</label>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0.01" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method *</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="">Select Payment Method</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="upi">UPI</option>
                            <option value="cheque">Cheque</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction_id" class="form-label">Transaction ID</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Bill Modal -->
<div class="modal fade" id="deleteBillModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Bill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" data-ajax="true">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete_bill">
                    <input type="hidden" name="bill_id" id="delete_bill_id">
                    
                    <p>Are you sure you want to delete this bill?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Bill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Calculate total amount
function calculateTotal() {
    const consultation = parseFloat(document.getElementById('consultation_fee').value) || 0;
    const medicine = parseFloat(document.getElementById('medicine_cost').value) || 0;
    const lab = parseFloat(document.getElementById('lab_test_cost').value) || 0;
    const other = parseFloat(document.getElementById('other_charges').value) || 0;
    const total = consultation + medicine + lab + other;
    document.getElementById('total_amount_display').textContent = total.toFixed(2);
}

function calculateEditTotal() {
    const consultation = parseFloat(document.getElementById('edit_consultation_fee').value) || 0;
    const medicine = parseFloat(document.getElementById('edit_medicine_cost').value) || 0;
    const lab = parseFloat(document.getElementById('edit_lab_test_cost').value) || 0;
    const other = parseFloat(document.getElementById('edit_other_charges').value) || 0;
    const total = consultation + medicine + lab + other;
    document.getElementById('edit_total_amount_display').textContent = total.toFixed(2);
}

// Add event listeners for total calculation
document.getElementById('consultation_fee').addEventListener('input', calculateTotal);
document.getElementById('medicine_cost').addEventListener('input', calculateTotal);
document.getElementById('lab_test_cost').addEventListener('input', calculateTotal);
document.getElementById('other_charges').addEventListener('input', calculateTotal);

document.getElementById('edit_consultation_fee').addEventListener('input', calculateEditTotal);
document.getElementById('edit_medicine_cost').addEventListener('input', calculateEditTotal);
document.getElementById('edit_lab_test_cost').addEventListener('input', calculateEditTotal);
document.getElementById('edit_other_charges').addEventListener('input', calculateEditTotal);

function viewBill(billId) {
    // Implement view bill functionality
    window.location.href = 'bill_details.php?id=' + billId;
}

function editBill(billId) {
    // Fetch bill data and populate edit form
    fetch('ajax/get_bill.php?id=' + billId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const bill = data.bill;
                document.getElementById('edit_bill_id').value = bill.bill_id;
                document.getElementById('edit_consultation_fee').value = bill.consultation_fee;
                document.getElementById('edit_medicine_cost').value = bill.medicine_cost;
                document.getElementById('edit_lab_test_cost').value = bill.lab_test_cost;
                document.getElementById('edit_other_charges').value = bill.other_charges;
                
                calculateEditTotal();
                new bootstrap.Modal(document.getElementById('editBillModal')).show();
            } else {
                alert('Error loading bill data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading bill data');
        });
}

function addPayment(billId) {
    document.getElementById('payment_bill_id').value = billId;
    new bootstrap.Modal(document.getElementById('addPaymentModal')).show();
}

function deleteBill(billId) {
    document.getElementById('delete_bill_id').value = billId;
    new bootstrap.Modal(document.getElementById('deleteBillModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
