<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<h2>Registration</h2>
<form method="post">
    Matric: <input type="text" name="matric" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Role: 
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
        <option value="admin">Admin</option>
    </select><br><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {
    include 'db.php';
    $matric   = $_POST['matric'];
    $name     = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $sql = "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $matric, $name, $password, $role);
    if ($stmt->execute()) {
        echo "<p style='color:green'>Registration successful!</p>";
    } else {
        echo "<p style='color:red'>Error: " . $stmt->error . "</p>";
    }
}
?>
</body>
</html>