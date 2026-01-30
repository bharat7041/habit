<?php include "db.php"; include "header.php"; ?>

<h2>View Salary Records</h2>
<style>
.edit-btn {
    background-color: #FFCA2C;
    padding: 6px 12px;
    color: #000;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
}
.edit-btn:hover { background-color: #e0ad00; }
</style>

<?php
$search = $_GET['search'] ?? '';
$department_id = $_GET['department_id'] ?? '';
$selected_month = $_GET['month'] ?? '';

$months_res = $conn->query("
    SELECT DISTINCT month FROM salary_records
    UNION
    SELECT DISTINCT month FROM relieved_salary_records
    ORDER BY month DESC
");
$available_months = [];
while ($row = $months_res->fetch_assoc()) { $available_months[] = $row['month']; }
?>

<form method="get" style="margin-bottom: 20px;">
    Search by Name:
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">

    Filter by Department:
    <select name="department_id">
        <option value="">All Departments</option>
        <?php
        $dept_result = $conn->query("SELECT * FROM departments");
        while ($dept = $dept_result->fetch_assoc()) {
            $selected = ($department_id == $dept['id']) ? 'selected' : '';
            echo "<option value='{$dept['id']}' $selected>{$dept['name']}</option>";
        }
        ?>
    </select>

    Filter by Month:
    <select name="month">
        <option value="">All Months</option>
        <?php foreach ($available_months as $month) {
            $sel = ($month == $selected_month) ? 'selected' : '';
            echo "<option value='$month' $sel>$month</option>";
        } ?>
    </select>

    <button type="submit">Apply</button>
    <a href="view_salary.php">Reset</a>

    <a href="export_salary_excel.php?search=<?= urlencode($search) ?>&department_id=<?= urlencode($department_id) ?>&month=<?= urlencode($selected_month) ?>" target="_blank">
        <button type="button">Export to Excel</button>
    </a>
    <a href="export_salary_pdf.php?search=<?= urlencode($search) ?>&department_id=<?= urlencode($department_id) ?>&month=<?= urlencode($selected_month) ?>" target="_blank">
        <button type="button">Export to PDF</button>
    </a>
</form>

<table border="1" cellpadding="10" cellspacing="0">
    <tr style="background:#eee;">
        <th rowspan="2">#</th>
        <th rowspan="2">Employee</th>
        <th rowspan="2">Designation</th>
        <th rowspan="2">Account No.</th>
        <th rowspan="2">Bank</th>
        <th rowspan="2">IFSC</th>
        <th rowspan="2">DOJ</th>
        <th rowspan="2">Month</th>
        <th rowspan="2">DOR</th>
        <th colspan="8">Earnings</th>
        <th colspan="7">Deductions</th> <!-- was 6, now 7 (added CL) -->
        <th rowspan="2"><strong>Net Salary</strong></th>
    </tr>
    <tr style="background:#f8f8f8;">
        <th>Basic</th>
        <th>AGP</th>
        <th>DA</th>
        <th>HRA</th>
        <th>Medical</th>
        <th>T.A.</th>
        <th>Other</th>
        <th><strong>Gross</strong></th>
        <th>PF</th>
        <th>Pro. Tax</th>
        <th>TDS</th>
        <th>Another</th>
        <th>CL</th>   <!-- NEW -->
        <th>LWP</th>
        <th>Total Deduction</th>
    </tr>

    <?php
    $serial = 1;
    $tables = [
        ["salary_records", "employees", false],
        ["relieved_salary_records", "relieved_employees", true]
    ];

    foreach ($tables as [$salary_table, $emp_table, $is_relieved]) {
        $query = "
            SELECT s.*, e.name, e.designation, e.account_number, e.bank_name, e.ifsc, e.doj, e.dor,
                   e.basic_salary, e.agp, e.da, e.hra,
                   e.med_allow, e.ta, e.other_allow, e.gross_salary
            FROM $salary_table s
            LEFT JOIN $emp_table e ON s.employee_id = e.id
            WHERE 1
        ";

        if ($search) {
            $query .= " AND e.name LIKE '%" . $conn->real_escape_string($search) . "%'";
        }
        if ($department_id) {
            $query .= " AND e.department_id = " . intval($department_id);
        }
        if ($selected_month) {
            $query .= " AND s.month = '" . $conn->real_escape_string($selected_month) . "'";
        }

        $query .= " ORDER BY s.id DESC";

        $records = $conn->query($query);
        while ($row = $records->fetch_assoc()) {
            $gross = round($row['gross_salary']);
            $pf = round($row['pf']);
            $pt = round($row['professional_tax']);
            $tds = round($row['tds']);
            $another = round($row['another']);
            $cl = isset($row['cl']) ? (float)$row['cl'] : 0.0; // NEW

            // Only LWP affects salary
            $lwp_deduction = ($gross / 30) * (float)$row['lwp'];

            $temp_deduction = $pf + $pt + $tds + $another + $lwp_deduction;
            $temp_net = $gross - $temp_deduction;

            if (($temp_net - $pt) < 12000) {
                $pt = 0;
                $total_deduction = $pf + $pt + $tds + $another + $lwp_deduction;
                $net_salary = $gross - $total_deduction;
            } else {
                $total_deduction = $temp_deduction;
                $net_salary = $temp_net;
            }

            $dor_td = $is_relieved
                ? "<td style='background:red; color:white;'>" . ($row['dor'] ?? '-') . "</td>"
                : "<td>-</td>";

            echo "<tr>
                <td>{$serial}</td>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['designation']) . "</td>
                <td>" . htmlspecialchars($row['account_number']) . "</td>
                <td>" . htmlspecialchars($row['bank_name']) . "</td>
                <td>" . htmlspecialchars($row['ifsc']) . "</td>
                <td>" . htmlspecialchars($row['doj']) . "</td>
                <td>" . htmlspecialchars($row['month']) . "</td>
                $dor_td
                <td>₹ " . round($row['basic_salary']) . "</td>
                <td>₹ " . round($row['agp']) . "</td>
                <td>₹ " . round($row['da']) . "</td>
                <td>₹ " . round($row['hra']) . "</td>
                <td>₹ " . round($row['med_allow']) . "</td>
                <td>₹ " . round($row['ta']) . "</td>
                <td>₹ " . round($row['other_allow']) . "</td>
                <td><strong>₹ {$gross}</strong></td>
                <td>₹ {$pf}</td>
                <td>₹ {$pt}</td>
                <td>₹ {$tds}</td>
                <td>₹ {$another}</td>
                <td>" . number_format($cl, 2) . " days</td> <!-- NEW -->
                <td>" . number_format((float)$row['lwp'], 2) . " (₹" . round($lwp_deduction) . ")</td>
                <td><strong>₹ " . round($total_deduction) . "</strong></td>
                <td><strong>₹ {$net_salary}</strong></td>
            </tr>";

            $serial++;
        }
    }
    ?>
</table>

<?php include "footer.php"; ?>
