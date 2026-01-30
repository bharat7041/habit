<?php session_start(); include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #f1f3f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 400px;
        }
        .box h2 { margin-bottom: 20px; }
        .box input, .box button {
            width: 100%;
            padding: 10px;
            margin: 8px 0 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .success { background: #d4edda; color: #155724; padding: 10px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; }
    </style>
</head>
<body>
<div class="box">
    <h2>User Login</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];

        $res = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($res->num_rows === 1) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['position'] = $user['position'];
                echo "<div class='success'>✅ Login successful! Redirecting...</div>";
                header("Location: https://habit.vidhyadeepuni.ac.in/");
                exit;
            } else {
                echo "<div class='error'>❌ Incorrect password.</div>";
            }
        } else {
            echo "<div class='error'>❌ Email not found.</div>";
        }
    }
    ?>
</div>
</body>
</html>
