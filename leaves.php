<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
include 'config.php';

$result = $conn->query("SELECT l.id, e.name AS employee, l.start_date, l.end_date, l.status
                        FROM leaves l
                        LEFT JOIN employees e ON l.employee_id = e.id
                        ORDER BY l.id DESC");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Leaves</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Leaves <a href="add_leave.php" class="btn btn-primary float-end">Request Leave</a></h2>
<table class="table table-bordered table-striped mt-3">
    <thead>
        <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($leave = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $leave['id']; ?></td>
                    <td><?php echo htmlspecialchars($leave['employee']); ?></td>
                    <td><?php echo $leave['start_date']; ?></td>
                    <td><?php echo $leave['end_date']; ?></td>
                    <td><?php echo $leave['status']; ?></td>
                    <td>
                        <a href="approve_leave.php?id=<?php echo $leave['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                        <a href="reject_leave.php?id=<?php echo $leave['id']; ?>" class="btn btn-sm btn-danger">Reject</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No leaves found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>
</html>
