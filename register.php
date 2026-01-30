<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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
        .box input, .box select, .box button {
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
    <h2>Register User</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="position" required>
            <option value="admin">Admin</option>
            <option value="handler">Handler</option>
        </select>
        <button type="submit">Register</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $position = $_POST['position'];

        $exists = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($exists->num_rows > 0) {
            echo "<div class='error'>⚠️ Email already exists!</div>";
        } else {
            $conn->query("INSERT INTO users (name, email, password, position) 
                          VALUES ('$name', '$email', '$password', '$position')");
            echo "<div class='success'>✅ Registered successfully!</div>";
        }
    }
    ?>
</div>
</body>
</html>
