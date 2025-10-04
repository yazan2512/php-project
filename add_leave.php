<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
include 'config.php';

$empRes = $conn->query("SELECT * FROM employees");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $emp_id = $_POST['employee_id'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $status = "Pending";

    $stmt = $conn->prepare("INSERT INTO leaves (employee_id, start_date, end_date, status) VALUES (?,?,?,?)");
    $stmt->bind_param("isss",$emp_id,$start,$end,$status);
    $stmt->execute();
    header("Location: leaves.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Request Leave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Request Leave</h2>
<form method="post">
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
            <option value="">Select Employee</option>
            <?php while($e = $empRes->fetch_assoc()): ?>
                <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['name']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Submit Request</button>
    <a href="leaves.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
