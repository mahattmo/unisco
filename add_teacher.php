<?php
include('config.php');

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$department = $_POST['department'];

$conn->query("INSERT INTO teachers (name,email,phone,department) VALUES ('$name','$email','$phone','$department')");

$res = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
while($row = $res->fetch_assoc()):
?>
  <div class="col-md-4">
    <div class="card shadow-sm border-0 teacher-card">
      <div class="card-body">
        <h5 class="fw-bold"><?= htmlspecialchars($row['name']) ?></h5>
        <p class="mb-1"><i class="bi bi-envelope"></i> <?= htmlspecialchars($row['email']) ?></p>
        <p class="mb-1"><i class="bi bi-telephone"></i> <?= htmlspecialchars($row['phone']) ?></p>
        <p class="mb-2"><i class="bi bi-building"></i> <?= htmlspecialchars($row['department']) ?></p>
        <button class="btn btn-sm btn-danger deleteBtn" data-id="<?= $row['id'] ?>">
          <i class="bi bi-trash"></i> Delete
        </button>
      </div>
    </div>
  </div>
<?php endwhile; ?>
