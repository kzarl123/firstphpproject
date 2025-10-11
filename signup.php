<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username    = $_POST['username'];
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password
    $firstName   = $_POST['first_name'];
    $middleName  = $_POST['middle_name'];
    $lastName    = $_POST['last_name'];

    $fullName = trim($firstName . ' ' . $middleName . ' ' . $lastName);

    $sql = "INSERT INTO users (username, password, name) VALUES (?, ?, ?)";
    $stmt = $dbcon->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $fullName);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success text-center'>Signup successful! Redirecting...</div>";
        header("refresh:2;url=login.php");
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
    <title>Sign Up</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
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

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
        }

        .card {
            background-color: rgba(139, 139, 139, 0.4);
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            padding: 30px;
            width: 100%;
            max-width: 420px;
        }

        .form-control {
            padding: 6px 10px;
            font-size: 14px;
        }

        .nav-link:hover, .btn:hover {
            opacity: 0.85;
            transition: all 0.3s ease;
        }

        .position-relative span {
            cursor: pointer;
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
                <li class="nav-item"><a class="nav-link text-white" href="login.php">Log In</a></li>
                <li class="nav-item"><a class="nav-link bg-secondary text-white rounded px-3" href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <?php if (isset($message)) echo $message; ?>

    <div class="container">
        <div class="card">
            <h4 class="text-center mb-4 text-white">Create Account</h4>
            <form action="signup.php" method="post">
                <div class="form-group mb-3">
                    <label class="text-white"><b>Username</b></label>
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="form-group mb-3 position-relative">
                    <label class="text-white"><b>Password</b></label>
                    <input type="password" name="password" id="password" class="form-control pe-5" placeholder="Password" required>
                </div>
                <div class="form-group mb-3">
                    <label class="text-white"><b>First Name</b></label>
                    <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                </div>
                <div class="form-group mb-3">
                    <label class="text-white"><b>Middle Name</b></label>
                    <input type="text" name="middle_name" class="form-control" placeholder="Middle Name">
                </div>
                <div class="form-group mb-4">
                    <label class="text-white"><b>Last Name</b></label>
                    <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark"><b>Submit</b></button>
                    <a class="btn btn-outline-light" href="signup.php">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>