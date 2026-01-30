<?php
include "db.php";
$id = $_GET['id'] ?? '';
if ($id) {
    $conn->query("DELETE FROM employees WHERE id = $id");
}
header("Location: employee_list.php");
exit;
?>
