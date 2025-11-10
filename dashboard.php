<h1 class="h2 mb-4">Dashboard Overview</h1>

<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="card dash-card shadow-sm border-0">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h6 class="text-muted mb-2">Teachers</h6>
          <h3 class="fw-bold mb-0">
            <?= $conn->query("SELECT COUNT(*) AS c FROM teachers")->fetch_assoc()['c'] ?>
          </h3>
        </div>
        <div class="dash-icon bg-primary text-white"><i class="bi bi-person-badge"></i></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card dash-card shadow-sm border-0">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h6 class="text-muted mb-2">Students</h6>
          <h3 class="fw-bold mb-0">
            <?= $conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()['c'] ?>
          </h3>
        </div>
        <div class="dash-icon bg-success text-white"><i class="bi bi-mortarboard"></i></div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card dash-card shadow-sm border-0">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h6 class="text-muted mb-2">Parents</h6>
          <h3 class="fw-bold mb-0">
            <?= $conn->query("SELECT COUNT(*) AS c FROM parents")->fetch_assoc()['c'] ?>
          </h3>
        </div>
        <div class="dash-icon bg-warning text-white"><i class="bi bi-people"></i></div>
      </div>
    </div>
  </div>

  <!-- 🏫 Faculties -->
  <div class="col-md-3">
    <div class="card dash-card shadow-sm border-0">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h6 class="text-muted mb-2">Faculties</h6>
          <h3 class="fw-bold mb-0">
            <?= $conn->query("SELECT COUNT(*) AS c FROM faculties")->fetch_assoc()['c'] ?>
          </h3>
        </div>
        <div class="dash-icon bg-info text-white"><i class="bi bi-building"></i></div>
      </div>
    </div>
  </div>
</div>

<!-- 📊 Charts -->
<div class="row">
  <!-- Students by Department -->
  <div class="col-lg-8">
    <div class="card shadow-sm border-0">
      <div class="card-header fw-bold">Students by Department</div>
      <div class="card-body">
        <canvas id="studentsChart" height="150"></canvas>
      </div>
    </div>
  </div>

  <!-- Fees Summary -->
  <div class="col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-header fw-bold">Fees Summary</div>
      <div class="card-body">
        <canvas id="feesChart" height="150"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Charts Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// === Students by Department ===
const ctxStudents = document.getElementById('studentsChart').getContext('2d');
new Chart(ctxStudents, {
  type: 'bar',
  data: {
    labels: [<?php
      $res = $conn->query("SELECT department, COUNT(*) AS total FROM students GROUP BY department");
      $labels = [];
      $values = [];
      while ($row = $res->fetch_assoc()) {
        $labels[] = '"' . $row['department'] . '"';
        $values[] = $row['total'];
      }
      echo implode(',', $labels);
    ?>],
    datasets: [{
      label: 'Students',
      data: [<?php echo implode(',', $values); ?>],
      backgroundColor: 'rgba(54, 162, 235, 0.6)',
      borderColor: 'rgba(54, 162, 235, 1)',
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    scales: { y: { beginAtZero: true } }
  }
});

// === Fees Summary Chart ===
const ctxFees = document.getElementById('feesChart').getContext('2d');
new Chart(ctxFees, {
  type: 'doughnut',
  data: {
    labels: ['Paid', 'Pending', 'Overdue'],
    datasets: [{
      data: [65, 25, 10], // Tusaale ahaan, waxaad ku beddeli kartaa SQL data dhab ah
      backgroundColor: ['#28a745', '#ffc107', '#dc3545']
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' }
    }
  }
});
</script>
