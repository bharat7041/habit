<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$page_title = $page_title ?? "Salary Management System";
$user_name = $_SESSION['name'] ?? "User";

?>
<?php $position = $_SESSION['position'] ?? ''; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fc;
            margin: 0;
            padding-top: 80px;
        }
        header {
            background: #18457A;
            color: white;
            padding: 15px 30px;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            margin: 0;
            font-size: 20px;
        }
        nav a {
            color: white;
            margin-right: 15px;
            font-weight: 600;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .user-info {
            font-size: 14px;
        }
        .user-info a {
            color: #ffd;
            margin-left: 10px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
        }
        h2 {
            color: #18457A;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th {
            background: #18457A;
            color: white;
        }
        input[type="text"], input[type="number"], select {
            padding: 8px;
            margin-right: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            padding: 8px 16px;
            background-color: #18457A;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #102e5c;
        }
        form {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<header>
    <div>
        <h1>💼 Salary Management</h1>
        <?php $position = $_SESSION['position'] ?? ''; ?>
        <nav>
            <a href="index.php">Home</a>
            <a href="add_department.php">Departments</a>
            <a href="add_employee.php">Employees</a>
            <a href="monthly_salary.php">Salary Entry</a>
            <a href="view_salary.php">View Records</a>
            <a href="employee_list.php">View Employees</a>
            <a href="salary_slip_list.php">Salary Slip Generate</a>
            <a href="relieve_employee.php">Relieve</a>
            <a href="edit_salary.php">Rare Change</a>
            <a href="salary_delete.php">Action Salary</a>
             <a href="change_password.php">change password</a>
             <a href="increment.php">Increment</a>

        
            <?php if ($position === 'admin'): ?>
                <a href="salary_difference.php">Habit</a>
                <a href="salary_payment_status.php">Pay Status</a>
                <a href="update_actual_salary.php">Update Habit</a>
                <a href="salary_other_update.php">Add another habit</a>
                
            <?php endif; ?>
        </nav>
    </div>
    <div class="user-info">
        Welcome |
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
