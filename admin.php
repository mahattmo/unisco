<h1 class="h2 mb-4">Admin Panel</h1>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
  <?php
  $cards = [
    ['title'=>'Teachers','icon'=>'bi-person-badge','bg'=>'bg-primary','query'=>"SELECT COUNT(*) AS c FROM teachers"],
    ['title'=>'Students','icon'=>'bi-mortarboard','bg'=>'bg-success','query'=>"SELECT COUNT(*) AS c FROM students"],
    ['title'=>'Parents','icon'=>'bi-people','bg'=>'bg-warning','query'=>"SELECT COUNT(*) AS c FROM parents"],
    ['title'=>'Fees Collected','icon'=>'bi-cash-stack','bg'=>'bg-danger','query'=>"SELECT SUM(amount) AS c FROM fees"]
  ];

  foreach($cards as $c){
    $r = $conn->query($c['query'])->fetch_assoc()['c'] ?? 0;
    echo '<div class="col-md-3">
      <div class="card admin-card shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-2">'.$c['title'].'</h6>
            <h3 class="fw-bold mb-0">'.$r.'</h3>
          </div>
          <div class="admin-icon '.$c['bg'].' text-white"><i class="bi '.$c['icon'].'"></i></div>
        </div>
      </div>
    </div>';
  }
  ?>
</div>

<!-- Teachers Table -->
<div class="card shadow-sm border-0">
  <div class="card-header fw-bold">Teachers List</div>
  <div class="card-body">
    <input type="text" id="searchTable" placeholder="Search Teachers..." class="form-control mb-3">
    <table class="table table-hover table-striped table-bordered" id="teachersTable">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Department</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i=1;
        $res = $conn->query("SELECT * FROM teachers");
        while($row = $res->fetch_assoc()){
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['phone']}</td>
                  <td>{$row['department']}</td>
                </tr>";
          $i++;
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
