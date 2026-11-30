<?php
session_start();
include 'db.php';
$error = "";
if (isset($_POST['submit'])) {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name']   = $user['name'];
            header("Location: display.php");
            exit;
        }
    }
    $error = "Invalid username or password, try login again.";
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Login</h2>
<form method="post">
    Matric: <input type="text" name="matric" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" name="submit" value="Login">
</form>
<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<p><a href="register.php">Register here if you have not.</a></p>
</body>
</html>