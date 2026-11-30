<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
        $name    = "Nur Farida Hamimi binti Mohd Yusof";
        $matric  = "AI240043";
        $course  = "BIC21203";
        $year    = "3";
        $address = "No 6, Jalan Robena, Parit Raja, Batu Pahat, Johor";
    ?>
    <table border="1" cellpadding="5">
        <tr><td>Name</td><td><?php echo $name; ?></td></tr>
        <tr><td>Matric Number</td><td><?php echo $matric; ?></td></tr>
        <tr><td>Course</td><td><?php echo $course; ?></td></tr>
        <tr><td>Year of Study</td><td><?php echo $year; ?></td></tr>
        <tr><td>Address</td><td><?php echo $address; ?></td></tr>
    </table>
</body>
</html>