<?php include "db.php"; include "header.php"; ?>

<h2>Generate Salary Slip</h2>

<?php
$selectedDept = $_GET['department_id'] ?? '';
$selectedMonth = $_GET['month'] ?? '';

// Get list of months from salary_records
$month_result = $conn->query("SELECT DISTINCT month FROM salary_records ORDER BY id DESC");
$months = [];
while ($row = $month_result->fetch_assoc()) {
    $months[] = $row['month'];
}
?>

<form method="get" style="margin-bottom: 15px;">
    <label>Department:</label>
    <select name="department_id" onchange="this.form.submit()">
        <option value="">-- All Departments --</option>
        <?php
        $dept_result = $conn->query("SELECT * FROM departments");
        while ($dept = $dept_result->fetch_assoc()) {
            $selected = ($selectedDept == $dept['id']) ? 'selected' : '';
            echo "<option value='{$dept['id']}' $selected>{$dept['name']}</option>";
        }
        ?>
    </select>

    &nbsp;&nbsp;

    <label>Month:</label>
    <select name="month" onchange="this.form.submit()">
        <option value="">-- All Months --</option>
        <?php
        foreach ($months as $month) {
            $selected = ($selectedMonth == $month) ? 'selected' : '';
            echo "<option value=\"$month\" $selected>$month</option>";
        }
        ?>
    </select>
</form>

<table border="1" cellpadding="10" cellspacing="0">
    <tr style="background:#eee;">
        <th>Employee</th>
        <th>Department</th>
        <th>Month</th>
        <th>Net Salary</th>
        <th>Download Slip</th>
    </tr>

<?php
$query = "
    SELECT s.employee_id, s.month, s.calculated_salary, e.name, d.name AS dept
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE 1
";

if (!empty($selectedMonth)) {
    $query .= " AND s.month = '" . $conn->real_escape_string($selectedMonth) . "'";
} else {
    // Default to latest month
    $latest_month_result = $conn->query("SELECT MAX(month) as latest_month FROM salary_records");
    $latest_month_row = $latest_month_result->fetch_assoc();
    $selectedMonth = $latest_month_row['latest_month'];
    $query .= " AND s.month = '" . $conn->real_escape_string($selectedMonth) . "'";
}

if (!empty($selectedDept)) {
    $query .= " AND d.id = " . intval($selectedDept);
}

$query .= " ORDER BY e.name ASC";

$result = $conn->query($query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rounded_salary = round($row['calculated_salary']);
        echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['dept']}</td>
            <td>{$row['month']}</td>
            <td>₹ {$rounded_salary}</td>
            <td><a href='generate_salary_slip.php?id={$row['employee_id']}&month=" . urlencode($row['month']) . "' target='_blank'>
                <button type='button'>📄 Download PDF</button></a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'><em>No salary records found.</em></td></tr>";
}
?>

</table>

<?php include "footer.php"; ?>
