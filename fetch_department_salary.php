<?php
include "db.php";

$month = $_GET['month'] ?? date('m', strtotime("-1 month"));
$year = $_GET['year'] ?? date('Y', strtotime("-1 month"));
$ym = "$year-$month";

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");

while ($dept = $departments->fetch_assoc()) {
    $dept_id = $dept['id'];

    // Active employees salary for selected month
    $query1 = "
        SELECT SUM(calculated_salary) AS total
        FROM salary_records
        JOIN employees ON salary_records.employee_id = employees.id
        WHERE employees.department_id = $dept_id
        AND salary_records.month = '$ym'
    ";
    $active_result = $conn->query($query1)->fetch_assoc();
    $active_salary = $active_result['total'] ?? 0;

    // Relieved employees salary for selected month
    $query2 = "
        SELECT SUM(calculated_salary) AS total
        FROM relieved_salary_records
        JOIN relieved_employees ON relieved_salary_records.employee_id = relieved_employees.id
        WHERE relieved_employees.department_id = $dept_id
        AND relieved_salary_records.month = '$ym'
    ";
    $relieved_result = $conn->query($query2)->fetch_assoc();
    $relieved_salary = $relieved_result['total'] ?? 0;

    $total = $active_salary + $relieved_salary;

    // Only show if total > 0
    if ($total > 0) {
        echo "<tr>
                <td><i class='fas fa-building' style='color:#3498db'></i></td>
                <td>{$dept['name']}</td>
                <td><strong>₹" . number_format($total, 2) . "</strong></td>
              </tr>";
    }
}
?>
