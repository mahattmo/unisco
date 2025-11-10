<?php
include __DIR__ . '/../config/db.php';

// =================== DELETE PARENT ===================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM parents WHERE id = $id");
    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// =================== ADD PARENT ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_parent'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("INSERT INTO parents (name, email, phone, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $name, $email, $phone, $address);
    $stmt->execute();
    $stmt->close();

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// =================== UPDATE PARENT ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_parent'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("UPDATE parents SET name=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->bind_param('ssssi', $name, $email, $phone, $address, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . basename($_SERVER['PHP_SELF']));
    exit();
}

// =================== FETCH PARENTS ===================
$query = "SELECT * FROM parents ORDER BY id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Parents Management</title>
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
        <h2 class="fw-bold text-primary">👨‍👩‍👧 Parents Management</h2>
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addParentForm">➕ Add Parent</button>
    </div>

    <!-- Add Parent Form -->
    <div id="addParentForm" class="collapse mb-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">Add New Parent</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="add_parent" value="1">
                    <div class="row g-3">
                        <div class="col-md-6"><input class="form-control" name="name" placeholder="Full Name" required></div>
                        <div class="col-md-6"><input class="form-control" name="email" placeholder="Email" type="email"></div>
                        <div class="col-md-6"><input class="form-control" name="phone" placeholder="Phone"></div>
                        <div class="col-md-6"><input class="form-control" name="address" placeholder="Address"></div>
                    </div>
                    <div class="text-center mt-4"><button class="btn btn-primary px-5">Save</button></div>
                </form>
            </div>
        </div>
    </div>

    <!-- Parents Table -->
    <div class="card">
        <div class="card-header bg-dark text-white">📋 Parents List</div>
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">✏️ Edit</button>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Are you sure you want to delete this parent?')">🗑️ Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Parent</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="update_parent" value="1">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control mb-2" required>
                                        <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control mb-2">
                                        <input type="text" name="phone" value="<?php echo $row['phone']; ?>" class="form-control mb-2">
                                        <input type="text" name="address" value="<?php echo $row['address']; ?>" class="form-control mb-2">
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
                    <tr><td colspan="6" class="text-center text-muted py-3">No parents found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
