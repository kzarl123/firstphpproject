<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username    = $_POST['username'];
    $password    = $_POST['password'];
    $firstName   = $_POST['first_name'];
    $middleName  = $_POST['middle_name'];
    $lastName    = $_POST['last_name'];

    // Combine name fields into one
    $fullName = trim($firstName . ' ' . $middleName . ' ' . $lastName);

    $sql = "INSERT INTO users (username, password, name) VALUES (?, ?, ?)";
    $stmt = $dbcon->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $fullName);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success text-center'>Signup successful!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
    $dbcon->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <style>
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 75vh;
            max-width: 400px;
            background-color: rgba(114, 114, 114, 0.9);
            margin-top: 40px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
        }
        body {
            background: url('fblogo.png') no-repeat center center fixed;
            background-size: 70%;
            background-color: rgb(255, 255, 255);
        }
        input.form-control {
            padding: 6px 10px;
            font-size: 14px;
            height: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark">
        <div class="container-fluid">     
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link text-white" href="home.html">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="about.html">About</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="https://www.facebook.com/kzarlemmanuelle.oria/">Contact us</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-white" href="login.php">Log In</a></li>
                <li class="nav-item"><a class="nav-link bg-light" href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <?php if (isset($message)) echo $message; ?>

    <div class="container">
        <form action="signup.php" method="post"> 
            <div class="form-group text-white">
                <label><b>Username</b></label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="form-group text-white">
                <label><b>Password</b></label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="form-group text-white">
                <label><b>First Name</b></label>
                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
            </div>
            <div class="form-group text-white">
                <label><b>Middle Name</b></label>
                <input type="text" name="middle_name" class="form-control" placeholder="Middle Name">
            </div>
            <div class="form-group text-white">
                <label><b>Last Name</b></label>
                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
            </div>
            <div class="mb-3 mt-3">
                <button type="submit" class="btn btn-dark"><b>Submit</b></button>
                <a class="btn btn-light" href="signup.php">Cancel</a>
            </div>
        </form>
    </div>