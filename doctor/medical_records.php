<?php
session_start();
require_once '../includes/functions.php';
require_once '../config/database.php';

// Check if user is logged in and is doctor
if (!isLoggedIn() || !hasRole('doctor')) {
    redirect('../login.php');
}

$page_title = 'Medical Records';
require_once '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Medical Records</h1>
            <a href="#" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add</a>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <input type="date" class="form-control" />
    </div>
    <div class="col-md-3">
        <select class="form-control" name="patient_id">
            <option value="">All Patients</option>
        </select>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Summary</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


