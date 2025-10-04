<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Fetch stats
$empCount = $conn->query("SELECT COUNT(*) AS total FROM employees")->fetch_assoc()['total'] ?? 0;
$deptCount = $conn->query("SELECT COUNT(*) AS total FROM departments")->fetch_assoc()['total'] ?? 0;
$pendingLeaves = $conn->query("SELECT COUNT(*) AS total FROM leaves WHERE status='Pending'")->fetch_assoc()['total'] ?? 0;

// Last 5 employees
$lastEmployees = $conn->query("SELECT e.id, e.name, e.email, e.phone, d.name AS department
                               FROM employees e 
                               LEFT JOIN departments d ON e.department_id = d.id
                               ORDER BY e.id DESC LIMIT 5");

// Last 5 leave requests
$lastLeaves = $conn->query("SELECT l.id, e.name AS employee, l.start_date, l.end_date, l.status
                            FROM leaves l
                            LEFT JOIN employees e ON e.id = l.employee_id
                            ORDER BY l.id DESC LIMIT 5");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?> </h2>
    <div><a href="logout.php" class="btn btn-danger">Logout</a></div>
  </div>

  <!-- Cards -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card text-white bg-success mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Employees</h5>
          <p class="card-text fs-3"><?php echo $empCount; ?></p>
          <a href="employees.php" class="btn btn-light btn-sm">Manage Employees</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-info mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Departments</h5>
          <p class="card-text fs-3"><?php echo $deptCount; ?></p>
          <a href="departments.php" class="btn btn-light btn-sm">View Departments</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-warning mb-3">
        <div class="card-body">
          <h5 class="card-title">Pending Leaves</h5>
          <p class="card-text fs-3"><?php echo $pendingLeaves; ?></p>
          <a href="leaves.php" class="btn btn-light btn-sm">Manage Leaves</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Last 5 Employees -->
  <h4>Last 5 Employees</h4>
  <table class="table table-bordered table-striped mb-4">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Department</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($lastEmployees && $lastEmployees->num_rows > 0): ?>
        <?php while($emp = $lastEmployees->fetch_assoc()): ?>
          <tr>
            <td><?php echo $emp['id']; ?></td>
            <td><?php echo htmlspecialchars($emp['name']); ?></td>
            <td><?php echo htmlspecialchars($emp['email']); ?></td>
            <td><?php echo htmlspecialchars($emp['phone']); ?></td>
            <td><?php echo htmlspecialchars($emp['department'] ?? '-'); ?></td>
            <td>
              <a href="edit_employee.php?id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="delete_employee.php?id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center">No employees found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Last 5 Leave Requests -->
  <h4>Last 5 Leave Requests</h4>
  <table class="table table-bordered table-striped mb-4">
    <thead>
      <tr>
        <th>#</th>
        <th>Employee</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($lastLeaves && $lastLeaves->num_rows > 0): ?>
        <?php while($l = $lastLeaves->fetch_assoc()): ?>
          <tr>
            <td><?php echo $l['id']; ?></td>
            <td><?php echo htmlspecialchars($l['employee']); ?></td>
            <td><?php echo $l['start_date']; ?></td>
            <td><?php echo $l['end_date']; ?></td>
            <td><?php echo $l['status']; ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center">No leave requests found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="mt-4">
    <a href="employees.php" class="btn btn-success">Employee Management</a>
    <a href="departments.php" class="btn btn-info">Departments</a>
    <a href="attendance.php" class="btn btn-warning">Attendance</a>
    <a href="leaves.php" class="btn btn-secondary">Leaves</a>
    <a href="payroll.php" class="btn btn-dark">Payroll</a>
  </div>
</body>
</html>
