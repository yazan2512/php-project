<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

// Fetch departments
$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Departments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Departments <a href="add_department.php" class="btn btn-primary float-end">Add Department</a></h2>
<table class="table table-bordered table-striped mt-3">
    <thead>
        <tr>
            <th>#</th>
            <th>Department Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($dept = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $dept['id']; ?></td>
                    <td><?php echo htmlspecialchars($dept['name']); ?></td>
                    <td>
                        <a href="edit_department.php?id=<?php echo $dept['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_department.php?id=<?php echo $dept['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3" class="text-center">No departments found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>
</html>
