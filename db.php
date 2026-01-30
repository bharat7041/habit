<?php
$conn = new mysqli("localhost", "developer", "pE%=uL~Hj@+}", "simple_salary");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
