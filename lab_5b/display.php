<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<style>
    table { border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 6px 12px; }
    th { background: #eee; }
</style>
</head>
<body>
<h2>User List</h2>
<table>
    <tr>
        <th>Matric</th><th>Name</th><th>Level</th><th colspan="2">Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['matric']}</td>
            <td>{$row['name']}</td>
            <td>{$row['role']}</td>
            <td><a href='update.php?matric={$row['matric']}'>Update</a></td>
            <td><a href='delete.php?matric={$row['matric']}'
                onclick=\"return confirm('Delete this user?');\">Delete</a></td>
        </tr>";
    }
    ?>
</table>
<br><a href="logout.php">Logout</a>
</body>
</html>