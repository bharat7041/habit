<?php
session_start();
include "db.php";
include "header.php";

// --- Access control ---
if (!isset($_SESSION['position']) || $_SESSION['position'] !== 'admin') {
    echo "<h3 style='color:red;'>⛔ Access Denied</h3>";
    include "footer.php";
    exit;
}
?>

<h2>Salary Difference Report</h2>

<?php
// --- Filters & defaults ---
$defaultMonth  = date('Y-m', strtotime('first day of last month'));
$selectedMonth = $_GET['month']         ?? $defaultMonth;
$selectedDept  = $_GET['department_id'] ?? '';
?>

<!-- Filter Form -->
<form method="get" style="margin-bottom:20px; display:flex; align-items:center;">
    <div>
        <label>Department:</label>
        <select name="department_id">
            <option value="">-- All Departments --</option>
            <?php
            $dept_result = $conn->query("SELECT * FROM departments");
            while ($dept = $dept_result->fetch_assoc()) {
                $sel = ($dept['id'] == $selectedDept) ? 'selected' : '';
                echo "<option value=\"" . htmlspecialchars($dept['id']) . "\" $sel>"
                     . htmlspecialchars($dept['name']) . "</option>";
            }
            ?>
        </select>
        <label style="margin-left:20px;">Month:</label>
        <input type="month" name="month" value="<?= htmlspecialchars($selectedMonth) ?>">
        <button type="submit">Filter</button>
    </div>
</form>

<!-- Export Form -->
<form method="post" action="export_salary_difference.php" style="margin-bottom:20px;">
    <input type="hidden" name="department_id" value="<?= htmlspecialchars($selectedDept) ?>">
    <input type="hidden" name="month" value="<?= htmlspecialchars($selectedMonth) ?>">
    <button type="submit">Export to Excel</button>
</form>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr style="background:#eee;">
        <th>Employee</th>
        <th>Department</th>
        <th>Month</th>
        <th>Salary</th>
        <th>Gross Salary</th>
        <th>Net Salary</th>
        <th>Professional Tax</th>
        <th>PF Deduction</th>
        <th>LWP</th>
        <th>CL</th> <!-- NEW -->
        <th>TDS Deduction</th>
        <th>Difference</th>
    </tr>
<?php
// Build & execute query (now grabbing s.tds and s.cl as well)
$query = "
    SELECT 
        s.month,
        s.lwp,
        s.cl,                        -- NEW
        s.calculated_salary AS net_salary,
        s.pf,
        s.tds,
        e.name,
        e.actual_salary,
        e.gross_salary,
        e.professional_tax,
        d.name AS dept
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE s.month = '" . $conn->real_escape_string(date('F Y', strtotime($selectedMonth))) . "'";

if (!empty($selectedDept)) {
    $query .= " AND d.id = " . intval($selectedDept);
}

$records = $conn->query($query);

// initialize totals
$sum_act       = 0;
$sum_gross     = 0;
$sum_net       = 0;
$sum_ptax      = 0;
$sum_pf        = 0;
$sum_tds       = 0;
$sum_lwp_days  = 0;
$sum_lwp_amt   = 0;
$sum_cl_days   = 0;  // NEW
$sum_diff      = 0;

$found = false;

while ($row = $records->fetch_assoc()) {
    $act     = round($row['actual_salary']);
    $gross   = round($row['gross_salary']);
    $net     = round($row['net_salary']);
    $ptax    = round($row['professional_tax']);
    $pf      = round($row['pf']);
    $tds     = round($row['tds']);
    $lwp     = (float)$row['lwp'];
    $cl      = isset($row['cl']) ? (float)$row['cl'] : 0.0; // NEW
    $lwp_cut = round(($act / 30) * $lwp);

    // recalc diff including TDS (CL does not affect salary)
    $diff = round($net - ($act - $lwp_cut - $ptax - $pf - $tds));

    // skip zero difference rows
    if ($diff === 0) {
        continue;
    }

    $found = true;

    // accumulate totals
    $sum_act      += $act;
    $sum_gross    += $gross;
    $sum_net      += $net;
    $sum_ptax     += $ptax;
    $sum_pf       += $pf;
    $sum_tds      += $tds;
    $sum_lwp_days += $lwp;
    $sum_lwp_amt  += $lwp_cut;
    $sum_cl_days  += $cl;     // NEW
    $sum_diff     += $diff;

    echo "<tr>
        <td>" . htmlspecialchars($row['name']) . "</td>
        <td>" . htmlspecialchars($row['dept']) . "</td>
        <td>" . htmlspecialchars($row['month']) . "</td>
        <td>₹ " . number_format($act) . "</td>
        <td>₹ " . number_format($gross) . "</td>
        <td>₹ " . number_format($net) . "</td>
        <td>₹ " . number_format($ptax) . "</td>
        <td>₹ " . number_format($pf) . "</td>
        <td>" . number_format($lwp, 2) . " days (₹ " . number_format($lwp_cut) . ")</td>
        <td>" . number_format($cl, 2) . " days</td> <!-- NEW -->
        <td>₹ " . number_format($tds) . "</td>
        <td><strong>₹ " . number_format($diff) . "</strong></td>
    </tr>";
}

if ($found) {
    // totals row
    echo "<tr style='font-weight:bold; background:#f0f0f0;'>
        <td>Total</td>
        <td></td>
        <td></td>
        <td>₹ " . number_format($sum_act) . "</td>
        <td>₹ " . number_format($sum_gross) . "</td>
        <td>₹ " . number_format($sum_net) . "</td>
        <td>₹ " . number_format($sum_ptax) . "</td>
        <td>₹ " . number_format($sum_pf) . "</td>
        <td>" . number_format($sum_lwp_days, 2) . " days (₹ " . number_format($sum_lwp_amt) . ")</td>
        <td>" . number_format($sum_cl_days, 2) . " days</td> <!-- NEW -->
        <td>₹ " . number_format($sum_tds) . "</td>
        <td>₹ " . number_format($sum_diff) . "</td>
    </tr>";
} else {
    echo "<tr><td colspan='12'><em>No data found for the selected filters.</em></td></tr>";
}
?>
</table>

<?php include "footer.php"; ?>
