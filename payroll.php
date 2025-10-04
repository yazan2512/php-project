<?php
include 'config.php';

// إضافة راتب جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id = $_POST['employee_id'];
    $month = $_POST['month'];
    $salary = $_POST['basic_salary'];
    $conn->query("INSERT INTO payroll (employee_id, month, basic_salary) VALUES ('$emp_id', '$month', '$salary')");
}

// الموظفين
$employees = $conn->query("SELECT * FROM employees");

// عرض الرواتب
$records = $conn->query("SELECT p.id, e.name, p.month, p.basic_salary 
                         FROM payroll p 
                         JOIN employees e ON p.employee_id = e.id
                         ORDER BY p.month DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Payroll</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Payroll Management</h2>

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
        <label>Month</label>
        <input type="text" name="month" placeholder="e.g. September 2025" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label>Basic Salary</label>
        <input type="number" step="0.01" name="basic_salary" class="form-control" required>
      </div>
    </div>
    <button type="submit" class="btn btn-dark mt-3">Add Payroll</button>
  </form>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Employee</th>
        <th>Month</th>
        <th>Basic Salary</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r = $records->fetch_assoc()): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= $r['name'] ?></td>
          <td><?= $r['month'] ?></td>
          <td><?= $r['basic_salary'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>
</html>
