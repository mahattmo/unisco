<?php
include __DIR__ . '/../config/db.php';

# =================== DELETE FACULTY ===================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM faculties WHERE id = $id");
    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

# =================== ADD FACULTY ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_faculty'])) {
    $faculty_name = trim($_POST['faculty_name']);
    $department = trim($_POST['department']);
    $stmt = $conn->prepare("INSERT INTO faculties (faculty_name, department) VALUES (?, ?)");
    $stmt->bind_param('ss', $faculty_name, $department);
    $stmt->execute();
    $stmt->close();
    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

# =================== GET ALL FACULTIES ===================
$result = $conn->query("SELECT * FROM faculties ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Faculties Management</title>
<style>
body { background: #f4f6fa; font-family: 'Segoe UI', sans-serif; }
.card { box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 12px; }
.table thead { background: linear-gradient(90deg,#0066ff,#00aaff); color: white; }
.btn-add { background: linear-gradient(90deg,#007bff,#00bfff); color: white; border: none; }
.btn-add:hover { opacity: .9; }
</style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">🏫 Faculties Management</h2>
        <button class="btn btn-add" data-bs-toggle="collapse" data-bs-target="#addFacultyForm">➕ Add Faculty</button>
    </div>

<!-- Add Faculty Form -->
<div id="addFacultyForm" class="collapse mb-4">
    <div class="card border-primary">
        <div class="card-header bg-primary text-white">Add New Faculty</div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="add_faculty" value="1">
                <div class="row g-3">
                    <!-- Faculty Name input -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Faculty Name</label>
                        <input type="text" class="form-control" name="faculty_name" 
                               placeholder="Enter Faculty Name" required>
                    </div>

                    <!-- Department input -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Department</label>
                        <input type="text" class="form-control" name="department" 
                               placeholder="Enter Department Name" required>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <button class="btn btn-primary px-5">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>


    <!-- Faculties List -->
    <div class="card">
        <div class="card-header bg-dark text-white">📋 Faculties List</div>
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Faculty Name</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['faculty_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td>
                            <a href="?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this faculty?')">🗑️ Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No faculties found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
