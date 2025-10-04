<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

// Fetch employees
$result = $conn->query("SELECT e.id, e.name, e.email, e.phone, d.name AS department
                        FROM employees e
                        LEFT JOIN departments d ON e.department_id = d.id
                        ORDER BY e.id DESC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Employees</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Employees <a href="add_employee.php" class="btn btn-primary float-end">Add Employee</a></h2>
<table class="table table-bordered table-striped mt-3">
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
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($emp = $result->fetch_assoc()): ?>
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
<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>
</html>
