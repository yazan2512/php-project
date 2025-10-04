<?php
include 'config.php';

// إضافة حضور جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $conn->query("INSERT INTO attendance (employee_id, date, status) VALUES ('$emp_id', '$date', '$status')");
}

// جلب الموظفين للحضور
$employees = $conn->query("SELECT * FROM employees");

// عرض السجلات
$records = $conn->query("SELECT a.id, e.name, a.date, a.status 
                         FROM attendance a 
                         JOIN employees e ON a.employee_id = e.id
                         ORDER BY a.date DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Attendance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Attendance Management</h2>

  <form method="POST" class="mb-4">
    <div class="row">
      <div class="col-md-4">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
          <?php while($e = $employees->fetch_assoc()): ?>
            <option value="<?= $e['id'] ?>"><?= $e['name'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label>Status</label>
        <select name="status" class="form-control" required>
          <option value="Present">Present</option>
          <option value="Absent">Absent</option>
        </select>
      </div>
    </div>
    <button type="submit" class="btn btn-success mt-3">Mark Attendance</button>
  </form>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Employee</th>
        <th>Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r = $records->fetch_assoc()): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= $r['name'] ?></td>
          <td><?= $r['date'] ?></td>
          <td><?= $r['status'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>
</html>
