<?php
include __DIR__ . '/../config/db.php';

// =================== DELETE STUDENT ===================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = $id");
    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// =================== ADD STUDENT ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age = intval($_POST['age']);
    $sex = $_POST['sex'];
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $semester = trim($_POST['semester']);

    $stmt = $conn->prepare("INSERT INTO students (name,email,age,sex,phone,department,semester) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('ssissss', $name,$email,$age,$sex,$phone,$department,$semester);
    $stmt->execute();
    $stmt->close();

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// =================== UPDATE STUDENT ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age = intval($_POST['age']);
    $sex = $_POST['sex'];
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $semester = trim($_POST['semester']);

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, age=?, sex=?, phone=?, department=?, semester=? WHERE id=?");
    $stmt->bind_param('ssissssi', $name,$email,$age,$sex,$phone,$department,$semester,$id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// =================== SEARCH & FILTER ===================
$search = $_GET['search'] ?? '';
$filterDept = $_GET['department'] ?? '';
$filterSem = $_GET['semester'] ?? '';

$query = "SELECT * FROM students WHERE 1";

if($search) {
    $search_safe = $conn->real_escape_string($search);
    $query .= " AND (name LIKE '%$search_safe%' OR email LIKE '%$search_safe%')";
}
if($filterDept) {
    $filterDept_safe = $conn->real_escape_string($filterDept);
    $query .= " AND department='$filterDept_safe'";
}
if($filterSem) {
    $filterSem_safe = $conn->real_escape_string($filterSem);
    $query .= " AND semester='$filterSem_safe'";
}

$query .= " ORDER BY id DESC";
$result = $conn->query($query);

// Fetch distinct departments and semesters
$departments = $conn->query("SELECT DISTINCT department FROM students WHERE department <> ''");
$semesters = $conn->query("SELECT DISTINCT semester FROM students WHERE semester <> ''");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Students Management</title>
<style>
body { background-color: #f8fafc; }
.card { box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-radius: 12px; }
.table thead { background: #0d6efd; color: white; }
.btn-action { padding: 5px 10px; border-radius: 8px; }
</style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">👨‍🎓 Students Management</h2>
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addStudentForm">➕ Add Student</button>
    </div>

    <!-- Add Student Form -->
    <div id="addStudentForm" class="collapse mb-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">Add New Student</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="add_student" value="1">
                    <div class="row g-3">
                        <div class="col-md-6"><input class="form-control" name="name" placeholder="Full Name" required></div>
                        <div class="col-md-6"><input class="form-control" name="email" placeholder="Email" type="email" required></div>
                        <div class="col-md-3"><input class="form-control" name="age" placeholder="Age" type="number"></div>
                        <div class="col-md-3">
                            <select class="form-select" name="sex">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-6"><input class="form-control" name="phone" placeholder="Phone"></div>
                        <div class="col-md-6"><input class="form-control" name="department" placeholder="Department"></div>
                        <div class="col-md-6"><input class="form-control" name="semester" placeholder="Semester"></div>
                    </div>
                    <div class="text-center mt-4"><button class="btn btn-primary px-5">Save</button></div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <form class="row g-3 mb-3" method="get" action="">
        <div class="col-md-4"><input class="form-control" name="search" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>"></div>
        <div class="col-md-3">
            <select class="form-select" name="department">
                <option value="">All Departments</option>
                <?php while($d = $departments->fetch_assoc()): ?>
                    <option value="<?php echo $d['department']; ?>" <?php if($filterDept==$d['department']) echo 'selected'; ?>><?php echo $d['department']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="semester">
                <option value="">All Semesters</option>
                <?php while($s = $semesters->fetch_assoc()): ?>
                    <option value="<?php echo $s['semester']; ?>" <?php if($filterSem==$s['semester']) echo 'selected'; ?>><?php echo $s['semester']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button></div>
    </form>

    <!-- Students Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">📋 Students List</div>
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Age</th><th>Sex</th>
                        <th>Phone</th><th>Department</th><th>Semester</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo $row['age']; ?></td>
                        <td><?php echo $row['sex']; ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['semester']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">✏️ Edit</button>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Are you sure you want to delete this student?')">🗑️ Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Student</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="update_student" value="1">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control mb-2" required>
                                        <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control mb-2" required>
                                        <input type="number" name="age" value="<?php echo $row['age']; ?>" class="form-control mb-2">
                                        <select name="sex" class="form-select mb-2">
                                            <option value="Male" <?php if($row['sex']=='Male') echo 'selected'; ?>>Male</option>
                                            <option value="Female" <?php if($row['sex']=='Female') echo 'selected'; ?>>Female</option>
                                        </select>
                                        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" class="form-control mb-2">
                                        <input type="text" name="department" value="<?php echo $row['department']; ?>" class="form-control mb-2">
                                        <input type="text" name="semester" value="<?php echo $row['semester']; ?>" class="form-control mb-2">
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">Save Changes</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center text-muted py-3">No students found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
