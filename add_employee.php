<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

// Fetch departments
$deptRes = $conn->query("SELECT * FROM departments");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept_id = $_POST['department_id'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("INSERT INTO employees (name,email,phone,department_id,salary) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssii",$name,$email,$phone,$dept_id,$salary);
    $stmt->execute();
    header("Location: employees.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Add Employee</h2>
<form method="post">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Department</label>
        <select name="department_id" class="form-control" required>
            <option value="">Select Department</option>
            <?php while($d = $deptRes->fetch_assoc()): ?>
                <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Salary</label>
        <input type="number" name="salary" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Add Employee</button>
    <a href="employees.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
