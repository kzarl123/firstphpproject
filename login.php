<?php
session_start();
include 'database.php';

$error = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); // ✅ Do NOT hash here

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $dbcon->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['name'];
            header("Location: students.php");
            exit();
        } else {
            $error = "<div class='alert alert-danger text-center fade show'>Invalid username or password.</div>";
        }
    } else {
        $error = "<div class='alert alert-danger text-center fade show'>Invalid username or password.</div>";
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
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: rgb(255, 255, 255);
            margin: 0;
            padding: 0;
        }

        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            padding: 30px;
            max-width: 400px;
            width: 100%;
        }

        input.form-control {
            padding: 6px 10px;
            font-size: 14px;
            height: auto;
        }

        .nav-link:hover, .btn:hover {
            opacity: 0.85;
            transition: all 0.3s ease;
        }

        .alert {
            margin-top: 20px;
            transition: opacity 0.5s ease-in-out;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark">
        <div class="container-fluid">     
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link text-white" href="home.html">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="about.html">About</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="https://www.google.com/imgres?q=monkey&imgurl=https%3A%2F%2Fmedia.newyorker.com%2Fphotos%2F59095bb86552fa0be682d9d0%2Fmaster%2Fw_2560%252Cc_limit%2FMonkey-Selfie.jpg&imgrefurl=https%3A%2F%2Fwww.newyorker.com%2Fnews%2Fdaily-comment%2Fmonkey-see-monkey-click&docid=v_PSyetucon13M&tbnid=UTkpTzwauE_9IM&vet=12ahUKEwjC1fDxo5yQAxXGcfUHHedCIIoQM3oECBgQAA..i&w=640&h=961&hcb=2&ved=2ahUKEwjC1fDxo5yQAxXGcfUHHedCIIoQM3oECBgQAA" target="_blank">Contact us</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link bg-secondary text-white rounded px-3" href="login.php">Log In</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <?php if ($error) echo $error; ?>

    <div class="container">
        <form method="post" action="login.php">
            <div class="form-group mb-3">
                <label class="text-dark"><b>Username</b></label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="form-group mb-4">
                <label class="text-dark"><b>Password</b></label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" name="login" class="btn btn-dark">Login</button>
                <a class="btn btn-light" href="login.php">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) alert.style.display = 'none';
        }, 4000);
    </script>
</body>
</html>