<?php
session_start();
if (!isset($_SESSION['matric'])) { header("Location: login.php"); exit; }
include 'db.php';

$matric = $_GET['matric'] ?? $_POST['matric'];
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $sql = "UPDATE users SET name=?, role=? WHERE matric=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();
    header("Location: display.php");
    exit;
}
$row = $conn->query("SELECT * FROM users WHERE matric='$matric'")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Update User</title></head>
<body>
<h2>Update User</h2>
<form method="post">
    <input type="hidden" name="matric" value="<?= $row['matric'] ?>">
    Matric: <input type="text" value="<?= $row['matric'] ?>" disabled><br><br>
    Name: <input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>
    Access Level:
    <select name="role">
        <option value="student"  <?= $row['role']=='student'?'selected':'' ?>>student</option>
        <option value="lecturer" <?= $row['role']=='lecturer'?'selected':'' ?>>lecturer</option>
        <option value="admin"    <?= $row['role']=='admin'?'selected':'' ?>>admin</option>
    </select><br><br>
    <input type="submit" name="update" value="Update">
    <a href="display.php">Cancel</a>
</form>
</body>
</html>