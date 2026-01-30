<?php include "db.php"; include "header.php"; ?>

<h2>Update 'Other' Allowance/Deduction</h2>

<?php
// Fetch all distinct months
$months_res = $conn->query("SELECT DISTINCT month FROM salary_records ORDER BY month DESC");
$available_months = [];
while ($row = $months_res->fetch_assoc()) {
    $available_months[] = $row['month'];
}

// Get department list
$departments = $conn->query("SELECT * FROM departments");

// Selected filters from GET
$selected_month = $_GET['month'] ?? '';
$selected_dept = $_GET['department_id'] ?? '';

if (!$selected_month && count($available_months)) {
    $selected_month = $available_months[0]; // Default to latest
}

// Encode function
function encodeCustomSalary($number) {
    $map = ['1' => 'V', '2' => 'I', '3' => 'M', '4' => 'A', '5' => 'T',
            '6' => 'H', '7' => 'J', '8' => 'P', '9' => 'D', '0' => 'D'];
    $digits = str_split($number);
    $encoded = '';
    foreach ($digits as $digit) {
        $encoded .= $map[$digit] ?? '';
    }
    return $encoded;
}
?>

<!-- 🔍 Filters -->
<form method="get" style="margin-bottom: 20px;">
    <label>Month:</label>
    <select name="month" onchange="this.form.submit()">
        <?php foreach ($available_months as $month) {
            $selected = ($month == $selected_month) ? 'selected' : '';
            echo "<option value='$month' $selected>$month</option>";
        } ?>
    </select>

    &nbsp;&nbsp;

    <label>Department:</label>
    <select name="department_id" onchange="this.form.submit()">
        <option value="">-- All Departments --</option>
        <?php while ($dept = $departments->fetch_assoc()) {
            $selected = ($selected_dept == $dept['id']) ? 'selected' : '';
            echo "<option value='{$dept['id']}' $selected>{$dept['name']}</option>";
        } ?>
    </select>
</form>

<!-- 💼 Editable Table -->
<form method="post">
    <input type="hidden" name="month" value="<?= htmlspecialchars($selected_month) ?>">
    <input type="hidden" name="department_id" value="<?= htmlspecialchars($selected_dept) ?>">

    <table border="1" cellpadding="10" cellspacing="0">
        <tr style="background:#eee;">
            <th>Employee</th>
            <th>Department</th>
            <th>Code</th>
            <th>Difference (₹)</th>
            <th>Other (Editable)</th>
        </tr>

        <?php
        $query = "
            SELECT s.id AS salary_id, s.month, s.lwp, s.calculated_salary AS net_salary, s.another,
                   e.name, e.actual_salary, e.gross_salary, e.professional_tax,
                   d.name AS dept
            FROM salary_records s
            JOIN employees e ON s.employee_id = e.id
            JOIN departments d ON e.department_id = d.id
            WHERE s.month = '" . $conn->real_escape_string($selected_month) . "'
        ";

        if (!empty($selected_dept)) {
            $query .= " AND d.id = " . intval($selected_dept);
        }

        $query .= " ORDER BY e.name ASC";
        $result = $conn->query($query);
        $hasRows = false;

        while ($row = $result->fetch_assoc()) {
            if (floatval($row['actual_salary']) == floatval($row['gross_salary'])) continue;

            $hasRows = true;

            $actual = floatval($row['actual_salary']);
            $encoded_salary = encodeCustomSalary(intval($actual));
            $net = floatval($row['net_salary']);
            $ptax = floatval($row['professional_tax']);
            $lwp = intval($row['lwp']);
            $lwp_cut = round(($actual / 30) * $lwp, 2);
            $diff = $net - ($actual - $lwp_cut - $ptax);

            $other_val = is_numeric($row['another']) ? $row['another'] : 0;

            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['dept']}</td>
                <td>{$encoded_salary}</td>
                <td><strong>₹ " . number_format($diff, 2) . "</strong></td>
                <td><input type='number' step='0.01' name='another[{$row['salary_id']}]' value='{$other_val}'></td>
            </tr>";
        }

        if (!$hasRows) {
            echo "<tr><td colspan='5'><em>No records found for selected filters.</em></td></tr>";
        }
        ?>
    </table>

    <?php if ($hasRows): ?>
        <br><button type="submit">Update 'Other' Values</button>
    <?php endif; ?>
</form>

<?php
// Save updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['another'])) {
    foreach ($_POST['another'] as $salary_id => $value) {
        $salary_id = intval($salary_id);
        $value = floatval($value);
        $conn->query("UPDATE salary_records SET another = $value WHERE id = $salary_id");
    }

    echo "<p><strong>✅ Other values updated!</strong></p>";
    echo "<meta http-equiv='refresh' content='1;url=?month=" . urlencode($_POST['month']) . "&department_id=" . urlencode($_POST['department_id']) . "'>";
}

include "footer.php";
?>
