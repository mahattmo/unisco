<?php
include __DIR__ . '/../config/db.php';

// Handle form submission (Add Fee)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_fee'])) {
    $student_name = $_POST['student_name'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $fee_type = $_POST['fee_type'];
    $payment_date = ($status == 'Paid') ? date('Y-m-d') : NULL;

    $stmt = $conn->prepare("INSERT INTO fees (student_name, department, semester, amount, status, fee_type, payment_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssisss', $student_name, $department, $semester, $amount, $status, $fee_type, $payment_date);
    $stmt->execute();
    $stmt->close();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM fees WHERE id=$id");
}

// Fetch fees
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';
$query = "SELECT * FROM fees WHERE student_name LIKE '%$search%'";

if ($filter && $filter !== 'All') {
    $query .= " AND status='$filter'";
}
$query .= " ORDER BY id DESC";
$res = $conn->query($query);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-primary">
        <i class="fas fa-money-check-alt me-2"></i> Fees Management
    </h2>
    <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addFee">
        <i class="fas fa-plus me-1"></i> Add Fee
    </button>
</div>

<!-- Add Fee Form -->
<div id="addFee" class="collapse">
    <div class="card card-body shadow-sm border-0">
        <form method="post">
            <input type="hidden" name="add_fee" value="1">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Student Name</label>
                    <input class="form-control" name="student_name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Department</label>
                    <input class="form-control" name="department" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Semester</label>
                    <select class="form-select" name="semester">
                        <option value="1st">1st</option>
                        <option value="2nd">2nd</option>
                        <option value="3rd">3rd</option>
                        <option value="4th">4th</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Fee Type</label>
                    <select class="form-select" name="fee_type">
                        <option value="Tuition">Tuition</option>
                        <option value="Hostel">Hostel</option>
                        <option value="Exam">Exam</option>
                        <option value="Salary">Salary</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Amount ($)</label>
                    <input type="number" step="0.01" class="form-control" name="amount" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Status</label>
                    <select class="form-select" name="status">
                        <option value="Paid">Paid</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 text-end">
                <button class="btn btn-success"><i class="fas fa-save me-1"></i> Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Search + Filter -->
<div class="d-flex justify-content-between align-items-center mt-4">
    <form method="get" class="d-flex align-items-center">
        <input type="hidden" name="page" value="fees">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by student name..." value="<?= htmlspecialchars($search) ?>">
        <select name="filter" class="form-select me-2" onchange="this.form.submit()">
            <option <?= $filter=='All'?'selected':'' ?>>All</option>
            <option value="Paid" <?= $filter=='Paid'?'selected':'' ?>>Paid</option>
            <option value="Pending" <?= $filter=='Pending'?'selected':'' ?>>Pending</option>
        </select>
        <button class="btn btn-outline-primary">Search</button>
    </form>
</div>

<!-- Fees Table -->
<div class="card mt-4 shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res && $res->num_rows > 0): ?>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['student_name']) ?></td>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['semester']) ?></td>
                            <td><?= htmlspecialchars($row['fee_type']) ?></td>
                            <td>$<?= htmlspecialchars($row['amount']) ?></td>
                            <td>
                                <span class="badge bg-<?= $row['status']=='Paid'?'success':'warning' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td><?= $row['payment_date'] ?: '—' ?></td>
                            <td>
                                <a href="?page=fees&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center text-muted">No fee records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
