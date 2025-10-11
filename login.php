<?php
include 'database.php';
session_start();

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $dbcon->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['name']; // or use $user['username'] if preferred
        header("Location: students.php");
        exit();
    } else {
        $error = "<div class='alert alert-danger text-center'>Invalid username or password.</div>";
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
    <title>Log in</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <style>
        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(114, 114, 114, 0.9);
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 400px;
            width: 100%;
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
                <li class="nav-item"><a class="nav-link bg-light" href="login.php">Log In</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <?php if ($error) echo $error; ?>

    <div class="container">
        <form method="post" action="login.php">
            <div class="form-group text-white">
                <label><b>Username</b></label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="form-group text-white mb-3">
                <label><b>Password</b></label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <button type="submit" name="login" class="btn btn-dark">Login</button>
                <a class="btn btn-light" href="login.php">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>