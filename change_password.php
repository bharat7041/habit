<?php
session_start();
include "db.php";
include "header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #f1f3f6;
            margin: 0;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 100px);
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
<div class="container">
    <div class="box">
        <h2>Change Password</h2>
        <form method="post">
            <input type="password" name="old_password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Update Password</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $old = $_POST['old_password'];
            $new = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];

            $result = $conn->query("SELECT password FROM users WHERE id=$userId");
            $user = $result->fetch_assoc();

            if (!password_verify($old, $user['password'])) {
                echo "<div class='error'>❌ Current password is incorrect.</div>";
            } elseif ($new !== $confirm) {
                echo "<div class='error'>❌ New passwords do not match.</div>";
            } elseif (strlen($new) < 6) {
                echo "<div class='error'>❌ Password should be at least 6 characters.</div>";
            } else {
                $hashed = password_hash($new, PASSWORD_DEFAULT);
                $conn->query("UPDATE users SET password='$hashed' WHERE id=$userId");
                echo "<div class='success'>✅ Password updated successfully!</div>";
            }
        }
        ?>
    </div>
</div>
</body>
</html>
