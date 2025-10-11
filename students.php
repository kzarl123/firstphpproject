<?php
session_start();
include 'database.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM students";  
$result = $dbcon->query($sql);
$students = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

$dbcon->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: rgb(255, 255, 255);
            margin: 0;
            padding: 0;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }

        .welcome {
            margin-top: 20px;
            text-align: center;
        }

        .table-container {
            background-color: rgba(118, 118, 118, 0.4);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            margin-top: 40px;
        }

        .nav-link {
            transition: background-color 0.3s ease;
        }

        .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark">
        <div class="container-fluid">     
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link bg-secondary text-white rounded px-3" href="students.php"><b>Home</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="about.html">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="https://www.google.com/imgres?q=monkey&imgurl=https%3A%2F%2Fmedia.newyorker.com%2Fphotos%2F59095bb86552fa0be682d9d0%2Fmaster%2Fw_2560%252Cc_limit%2FMonkey-Selfie.jpg&imgrefurl=https%3A%2F%2Fwww.newyorker.com%2Fnews%2Fdaily-comment%2Fmonkey-see-monkey-click&docid=v_PSyetucon13M&tbnid=UTkpTzwauE_9IM&vet=12ahUKEwjC1fDxo5yQAxXGcfUHHedCIIoQM3oECBgQAA..i&w=640&h=961&hcb=2&ved=2ahUKEwjC1fDxo5yQAxXGcfUHHedCIIoQM3oECBgQAA" target="_blank">Contact us</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="login.php" onclick="return confirm('Are you sure you want to log out?');">Log Out</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="welcome">
        <h4 class="text-white">Hi <?php echo htmlspecialchars($_SESSION['username']); ?></h4>
    </div>

    <div class="container table-container">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Firstname</th>
                        <th>Lastname</th>
                        <th>Student ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['id']); ?></td>
                        <td><?php echo htmlspecialchars($student['firstname']); ?></td>
                        <td><?php echo htmlspecialchars($student['lastname']); ?></td>
                        <td><?php echo htmlspecialchars($student['studentid']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>