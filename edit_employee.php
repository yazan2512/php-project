<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

include 'config.php';

$id = $_GET['id'];
$empRes = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();
$deptRes = $conn->query("SELECT * FROM departments");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept_id = $_POST['department_id'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("UPDATE employees SET name=?, email=?, phone=?, department_id=?, salary=? WHERE id=?");
    $stmt->bind_param("sssiii",$name,$email,$phone,$dept_id,$salary,$id);
    $stmt->execute();
    header("Location: employees.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Edit Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Edit Employee</h2>
<form method="post">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($empRes['name']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($empRes['email']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($empRes['phone']); ?>" required>
    </div>
    <div class="mb-3">
        <label>Department</label>
        <select name="department_id" class="form-control" required>
            <?php while($d = $deptRes->fetch_assoc()): ?>
                <option value="<?php echo $d['id']; ?>" <?php echo $d['id']==$empRes['department_id']?'selected':''; ?>>
                    <?php echo htmlspecialchars($d['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Salary</label>
        <input type="number" name="salary" class="form-control" value="<?php echo $empRes['salary']; ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Update Employee</button>
    <a href="employees.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
