<?php
include 'database.php';
$sql = "SELECT * FROM students";  
$result = $dbcon->query($sql);
$students = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

}
// $dbcon->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
    echo "Hi ". $_SESSION['username']; ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Studentid</th>
        </tr>
        <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo htmlspecialchars($student['id']); ?></td>
            <td><?php echo htmlspecialchars($student['firstname']); ?></td>
            <td><?php echo htmlspecialchars($student['lastname']); ?></td>
            <td><?php echo htmlspecialchars($student['studentid']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>