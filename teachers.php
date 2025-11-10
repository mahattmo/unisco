<?php
include __DIR__ . '/../config/db.php';

# =================== ADD TEACHER ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_teacher'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $major = trim($_POST['major']);

    $imagePath = '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/' . $fileName;
        }
    }

    $stmt = $conn->prepare("INSERT INTO teachers (name, email, phone, major, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $name, $email, $phone, $major, $imagePath);
    $stmt->execute();
    $stmt->close();

    echo "<div class='alert alert-success text-center'>✅ Teacher added successfully!</div>";
}

# =================== DELETE TEACHER ===================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM teachers WHERE id = $id");
    echo "<div class='alert alert-danger text-center'>🗑️ Teacher deleted!</div>";
}

# =================== UPDATE TEACHER ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_teacher'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $major = trim($_POST['major']);

    $updateQuery = "UPDATE teachers SET name='$name', email='$email', phone='$phone', major='$major' WHERE id=$id";
    $conn->query($updateQuery);

    echo "<div class='alert alert-info text-center'>✏️ Teacher updated successfully!</div>";
}

# =================== FETCH TEACHERS ===================
$result = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teachers Management</title>
<style>
body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; }
.card { box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-radius: 12px; }
.teacher-img { width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 2px solid #198754; }
.table thead { background: #198754; color: white; }
.btn-action { padding: 5px 10px; border-radius: 8px; }
#addTeacherForm { display: none; }
</style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-success">👨‍🏫 Teachers Management</h2>
        <button class="btn btn-success" id="toggleFormBtn">➕ Add Teacher</button>
    </div>

    <!-- Add Teacher Form -->
    <div id="addTeacherForm" class="mb-4">
        <div class="card border-success">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span>Add New Teacher</span>
                <button type="button" class="btn btn-sm btn-light" id="closeFormBtn">✖ Close</button>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="add_teacher" value="1">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Major</label>
                            <input type="text" name="major" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button class="btn btn-success px-5">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Teacher Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">📋 Teachers List</div>
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Major</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td>
                                <?php if (!empty($row['image'])): ?>
                                    <img src="../<?= $row['image']; ?>" class="teacher-img">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['phone']); ?></td>
                            <td><?= htmlspecialchars($row['major']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>">✏️ Edit</button>
                                <a href="?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Are you sure you want to delete this teacher?')">🗑️ Delete</a>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Edit Teacher</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="edit_teacher" value="1">
                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text" name="name" value="<?= htmlspecialchars($row['name']); ?>" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email" value="<?= htmlspecialchars($row['email']); ?>" class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Phone</label>
                                                <input type="text" name="phone" value="<?= htmlspecialchars($row['phone']); ?>" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>Major</label>
                                                <input type="text" name="major" value="<?= htmlspecialchars($row['major']); ?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">No teachers found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('toggleFormBtn').addEventListener('click', () => {
    document.getElementById('addTeacherForm').style.display = 'block';
    document.getElementById('toggleFormBtn').style.display = 'none';
});

document.getElementById('closeFormBtn').addEventListener('click', () => {
    document.getElementById('addTeacherForm').style.display = 'none';
    document.getElementById('toggleFormBtn').style.display = 'inline-block';
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
