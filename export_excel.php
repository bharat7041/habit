<?php
include "db.php";

$filename = "salary_records_" . date("Ymd_His") . ".xls";

// Headers
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

// Column Titles
echo "Employee\tDepartment\tMonth\tLWP\tFinal Salary\n";

// Filter Logic
$search = $_GET['search'] ?? '';
$department_id = $_GET['department_id'] ?? '';

$query = "
    SELECT e.name, d.name AS dept, s.month, s.lwp, s.calculated_salary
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

$result = $conn->query($query);

// Print rows
while ($row = $result->fetch_assoc()) {
    echo "{$row['name']}\t{$row['dept']}\t{$row['month']}\t{$row['lwp']}\t{$row['calculated_salary']}\n";
}
?>
