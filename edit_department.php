<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
include 'config.php';

$id = $_GET['id'];
$dept = $conn->query("SELECT * FROM departments WHERE id=$id")->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $stmt = $conn->prepare("UPDATE departments SET name=? WHERE id=?");
    $stmt->bind_param("si",$name,$id);
    $stmt->execute();
    header("Location: departments.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Edit Department</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Edit Department</h2>
<form method="post">
    <div class="mb-3">
        <label>Department Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($dept['name']); ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="departments.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
