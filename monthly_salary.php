<?php
include "db.php";
include "header.php";

// Default previous month/year
$currentMonth = date('n');
$currentYear  = date('Y');
$prevMonth    = $currentMonth - 1;
$prevYear     = $currentYear;
if ($prevMonth == 0) { $prevMonth = 12; $prevYear -= 1; }

// Selected filters
$selected_department = $_GET['department_id'] ?? '';
$selectedMonth = $_GET['month'] ?? date('F', mktime(0, 0, 0, $prevMonth, 10));
$selectedYear  = $_GET['year']  ?? $prevYear;
$selectedMonthYear = "$selectedMonth $selectedYear";
?>

<h2>📟 Monthly Salary Entry</h2>

<form method="get" style="margin-bottom: 20px;">
    Filter by Department:
    <select name="department_id">
        <option value="">All Departments</option>
        <?php
        $departments = $conn->query("SELECT * FROM departments");
        while ($d = $departments->fetch_assoc()) {
            $sel = ($d['id'] == $selected_department) ? 'selected' : '';
            echo "<option value='{$d['id']}' $sel>{$d['name']}</option>";
        }
        ?>
    </select>

    Month:
    <select name="month" required>
        <?php for ($m = 1; $m <= 12; $m++) {
            $monthName = date("F", mktime(0, 0, 0, $m, 10));
            $selected = ($monthName == $selectedMonth) ? "selected" : "";
            echo "<option value='$monthName' $selected>$monthName</option>";
        } ?>
    </select>

    Year:
    <select name="year" required>
        <?php for ($y = $currentYear - 3; $y <= $currentYear + 1; $y++) {
            $selected = ($y == $selectedYear) ? "selected" : "";
            echo "<option value='$y' $selected>$y</option>";
        } ?>
    </select>

    <button type="submit">Filter</button>
</form>

<form method="post">
    <input type="hidden" name="month" value="<?= $selectedMonth ?>">
    <input type="hidden" name="year" value="<?= $selectedYear ?>">

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Account No.</th>
            <th>Gross Salary</th>
            <th>PF</th>
            <th>Pro. Tax</th>
            <th>TDS</th>
            <th>Other Deduction</th>
            <th>LWP</th>
            <th>CL</th> <!-- NEW -->
            <th>Final Salary</th>
        </tr>

        <?php
        $emp_query = "SELECT * FROM employees";
        if ($selected_department != '') {
            $emp_query .= " WHERE department_id = " . (int)$selected_department;
        }

        $result = $conn->query($emp_query);
        $sr = 1;
        while ($row = $result->fetch_assoc()) {
            $emp_id = (int)$row['id'];
            $lwp = 0.00;
            $cl  = 0.00; // NEW

            // fetch any existing LWP + CL for the chosen month
            $check = $conn->query("
                SELECT lwp, cl 
                FROM salary_records 
                WHERE employee_id = $emp_id AND month = '{$conn->real_escape_string($selectedMonthYear)}'
                LIMIT 1
            ");
            if ($check && $check->num_rows > 0) {
                $existing = $check->fetch_assoc();
                $lwp = (float)$existing['lwp'];
                $cl  = (float)$existing['cl'];
            }

            $gross   = round($row['gross_salary']);
            $pf      = round($row['pf']);
            $pt      = round($row['professional_tax']);
            $tds     = round($row['tds']);
            $another = round($row['another']);

            // salary affected only by LWP
            $deduct_lwp  = ($gross / 30) * $lwp;
            $final_net   = $gross - ($pf + $pt + $tds + $another + $deduct_lwp);
            if (($final_net - $pt) < 12000) { $pt = 0; }
            $final_salary = round($gross - ($pf + $pt + $tds + $another + $deduct_lwp));

            echo "<tr>
                <td>{$sr}</td>
                <td>".htmlspecialchars($row['name'])."<input type='hidden' name='employee_ids[]' value='{$emp_id}'></td>
                <td>".htmlspecialchars($row['designation'])."</td>
                <td>".htmlspecialchars($row['account_number'])."</td>
                <td>₹ {$gross}</td>
                <td>₹ {$pf}</td>
                <td>₹ {$pt}</td>
                <td>₹ {$tds}</td>
                <td>₹ {$another}</td>
                <td><input type='number' step='0.01' min='0' name='lwp_{$emp_id}' value='".number_format($lwp,2,'.','')."' required></td>
                <td><input type='number' step='0.01' min='0' name='cl_{$emp_id}'  value='".number_format($cl,2,'.','')."' required></td>
                <td>₹ {$final_salary}</td>
            </tr>";

            $sr++;
        }
        ?>
    </table>

    <br><button type="submit">📂 Save Monthly Salary</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['employee_ids'])) {
    $month = $_POST['month'];
    $year  = $_POST['year'];
    $monthYear = "$month $year";
    $ids = $_POST['employee_ids'];
    $inserted = 0; $updated = 0;

    foreach ($ids as $emp_id) {
        $emp_id = (int)$emp_id;

        $emp = $conn->query("SELECT gross_salary, pf, professional_tax, tds, another FROM employees WHERE id=$emp_id")->fetch_assoc();

        $gross   = round($emp['gross_salary']);
        $pf      = round($emp['pf']);
        $pt      = round($emp['professional_tax']);
        $tds     = round($emp['tds']);
        $another = round($emp['another']);

        $lwp = isset($_POST["lwp_$emp_id"]) ? (float)$_POST["lwp_$emp_id"] : 0.0;
        $cl  = isset($_POST["cl_$emp_id"])  ? (float)$_POST["cl_$emp_id"]  : 0.0; // NEW

        // Only LWP affects salary
        $lwp_deduct   = ($gross / 30) * $lwp;
        $net_before_pt = $gross - ($pf + $pt + $tds + $another + $lwp_deduct);
        if (($net_before_pt - $pt) < 12000) { $pt = 0; }
        $final_salary = round($gross - ($pf + $pt + $tds + $another + $lwp_deduct));

        $escMonthYear = $conn->real_escape_string($monthYear);

        $check = $conn->query("SELECT id FROM salary_records WHERE employee_id = $emp_id AND month = '$escMonthYear' LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $record_id = (int)$check->fetch_assoc()['id'];
            $conn->query("
                UPDATE salary_records SET 
                    lwp = $lwp,
                    cl  = $cl,               -- NEW
                    calculated_salary = $final_salary,
                    pf = $pf,
                    professional_tax = $pt,
                    tds = $tds,
                    another = $another
                WHERE id = $record_id
            ");
            $updated++;
        } else {
            $conn->query("
                INSERT INTO salary_records 
                    (employee_id, month, lwp, cl, calculated_salary, pf, professional_tax, tds, another)
                VALUES
                    ($emp_id, '$escMonthYear', $lwp, $cl, $final_salary, $pf, $pt, $tds, $another)
            ");
            $inserted++;
        }
    }

    echo "<p><strong>✔️ $inserted inserted, 🔁 $updated updated.</strong></p>";
    echo "<meta http-equiv='refresh' content='1;url=monthly_salary.php?department_id=$selected_department&month=$month&year=$year'>";
}

include "footer.php";
?>
