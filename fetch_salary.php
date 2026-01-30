<?php
include "db.php";

$search = $_GET['search'] ?? '';
$department_id = $_GET['department_id'] ?? '';

$query = "
    SELECT s.id, e.name, d.name AS dept, s.month, s.lwp, s.calculated_salary
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE 1
";

if ($search) {
    $query .= " AND e.name LIKE '%$search%'";
}
if ($department_id) {
    $query .= " AND d.id = $department_id";
}

$records = $conn->query($query);

echo "<table border='1' cellpadding='10'>
    <tr>
        <th>Employee</th>
        <th>Department</th>
        <th>Month</th>
        <th>LWP</th>
        <th>Final Salary</th>
        <th>Actions</th>
    </tr>";

while ($row = $records->fetch_assoc()) {
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['dept']}</td>
        <td>{$row['month']}</td>
        <td>{$row['lwp']}</td>
        <td>₹ {$row['calculated_salary']}</td>
        <td><a href='edit_salary.php?id={$row['id']}'>Edit</a></td>
    </tr>";
}
echo "</table>";
?>
