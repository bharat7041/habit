<?php include "db.php"; include "header.php"; ?>

<h2>Add New Department</h2>

<style>
    .form-group { margin-bottom: 15px; }
    label { display: inline-block; width: 180px; font-weight: bold; vertical-align: top; }
    input { width: 250px; padding: 6px; }
</style>

<form method="post">
    <div class="form-group">
        <label>Department Name:</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>Account Number:</label>
        <input type="text" name="account_number" required>
    </div>
    <button type="submit">Add Department</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $account_number = $_POST['account_number'];

    $check = $conn->query("SELECT * FROM departments WHERE name = '$name'");
    if ($check->num_rows > 0) {
        echo "<p><strong>❌ Department already exists!</strong></p>";
    } else {
        $sql = "INSERT INTO departments (name, account_number) VALUES ('$name', '$account_number')";
        if ($conn->query($sql)) {
            echo "<p><strong>✅ Department added successfully!</strong></p>";
        } else {
            echo "<p><strong>❌ Error:</strong> " . $conn->error . "</p>";
        }
    }
}
include "footer.php"; ?>
