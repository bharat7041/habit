<?php
include "db.php";
include "header.php";

// Selected filters
$search_name = $_GET['search_name'] ?? '';
$selected_department = $_GET['department_id'] ?? '';
$selectedMonth = $_GET['month'] ?? date('F');
$selectedYear  = $_GET['year']  ?? date('Y');
$selectedMonthYear = "$selectedMonth $selectedYear";

// helpers
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<h2>📟 Salary Entry for One Employee</h2>

<!-- 🔍 Filter Form -->
<form method="get" style="margin-bottom: 20px;">
    Employee Name:
    <input type="text" name="search_name" value="<?= h($search_name) ?>">

    Department:
    <select name="department_id">
        <option value="">All Departments</option>
        <?php
        $departments = $conn->query("SELECT * FROM departments");
        while ($d = $departments->fetch_assoc()) {
            $sel = ($d['id'] == $selected_department) ? 'selected' : '';
            echo "<option value='{$d['id']}' $sel>".h($d['name'])."</option>";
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
        <?php for ($y = date('Y') - 3; $y <= date('Y') + 1; $y++) {
            $selected = ($y == $selectedYear) ? "selected" : "";
            echo "<option value='$y' $selected>$y</option>";
        } ?>
    </select>

    <button type="submit">Search</button>
</form>

<?php
if (!empty($search_name)) {
    // Build search safely
    $like = '%' . $conn->real_escape_string($search_name) . '%';
    $emp_query = "SELECT * FROM employees WHERE name LIKE '$like'";
    if ($selected_department != '') {
        $emp_query .= " AND department_id = " . (int)$selected_department;
    }

    $result = $conn->query($emp_query);
    if ($result && $result->num_rows > 0) {
        $row    = $result->fetch_assoc();
        $emp_id = (int)$row['id'];

        // Defaults
        $lwp = 0.00;
        $cl  = 0.00; // NEW

        // Pull existing LWP & CL for the month (if any)
        $escMonthYear = $conn->real_escape_string($selectedMonthYear);
        $check = $conn->query("SELECT lwp, cl FROM salary_records WHERE employee_id = $emp_id AND month = '$escMonthYear' LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $existing = $check->fetch_assoc();
            $lwp = (float)$existing['lwp'];
            $cl  = (float)$existing['cl'];
        }

        $gross   = (float)$row['gross_salary'];
        $pf      = (float)$row['pf'];
        $pt      = (float)$row['professional_tax'];
        $tds     = (float)$row['tds'];
        $another = (float)$row['another'];

        // Only LWP affects salary
        $deduct_lwp   = ($gross / 30) * $lwp;
        $net_before_pt = $gross - ($pf + $pt + $tds + $another + $deduct_lwp);
        if (($net_before_pt - $pt) < 12000) { $pt = 0; }
        $final_salary = $gross - ($pf + $pt + $tds + $another + $deduct_lwp);
        ?>

        <form method="post">
            <input type="hidden" name="employee_id" value="<?= $emp_id ?>">
            <input type="hidden" name="search_name" value="<?= h($search_name) ?>">
            <input type="hidden" name="department_id" value="<?= h($selected_department) ?>">
            <input type="hidden" name="month" value="<?= h($selectedMonth) ?>">
            <input type="hidden" name="year" value="<?= h($selectedYear) ?>">

            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <th>Name</th><th>Designation</th><th>Account No.</th>
                    <th>Gross</th><th>PF</th><th>PT</th><th>TDS</th><th>Other</th>
                    <th>LWP</th><th>CL</th> <!-- NEW -->
                    <th>Final</th>
                </tr>
                <tr>
                    <td><?= h($row['name']) ?></td>
                    <td><?= h($row['designation']) ?></td>
                    <td><?= h($row['account_number']) ?></td>
                    <td>₹ <?= number_format($gross,2) ?></td>
                    <td>₹ <?= number_format($pf,2) ?></td>
                    <td>₹ <?= number_format($pt,2) ?></td>
                    <td>₹ <?= number_format($tds,2) ?></td>
                    <td>₹ <?= number_format($another,2) ?></td>
                    <td><input type="number" step="0.01" min="0" name="lwp" value="<?= number_format($lwp,2,'.','') ?>" required></td>
                    <td><input type="number" step="0.01" min="0" name="cl"  value="<?= number_format($cl,2,'.','') ?>" required></td>
                    <td>₹ <?= number_format($final_salary, 2) ?></td>
                </tr>
            </table>
            <br><button type="submit">📂 Save Salary</button>
        </form>

        <?php
    } else {
        echo "<p><strong>No employee found matching '".h($search_name)."'.</strong></p>";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['employee_id'])) {
    $emp_id = (int)$_POST['employee_id'];
    $month  = $_POST['month'];
    $year   = $_POST['year'];
    $monthYear = "$month $year";

    $emp = $conn->query("SELECT gross_salary, pf, professional_tax, tds, another FROM employees WHERE id=$emp_id")->fetch_assoc();

    $gross   = (float)$emp['gross_salary'];
    $pf      = (float)$emp['pf'];
    $pt      = (float)$emp['professional_tax'];
    $tds     = (float)$emp['tds'];
    $another = (float)$emp['another'];

    $lwp = isset($_POST["lwp"]) ? (float)$_POST["lwp"] : 0.0;
    $cl  = isset($_POST["cl"])  ? (float)$_POST["cl"]  : 0.0; // NEW

    // Only LWP affects salary
    $lwp_deduct    = ($gross / 30) * $lwp;
    $net_before_pt = $gross - ($pf + $pt + $tds + $another + $lwp_deduct);
    if (($net_before_pt - $pt) < 12000) { $pt = 0; }
    $final_salary = $gross - ($pf + $pt + $tds + $another + $lwp_deduct);

    $escMonthYear = $conn->real_escape_string($monthYear);

    $check = $conn->query("SELECT id FROM salary_records WHERE employee_id = $emp_id AND month = '$escMonthYear' LIMIT 1");
    if ($check && $check->num_rows > 0) {
        $record_id = (int)$check->fetch_assoc()['id'];
        $conn->query("UPDATE salary_records SET 
            lwp = $lwp,
            cl  = $cl,               -- NEW
            calculated_salary = $final_salary,
            pf = $pf,
            professional_tax = $pt,
            tds = $tds,
            another = $another
            WHERE id = $record_id");
        echo "<p><strong>🔁 Salary updated successfully.</strong></p>";
    } else {
        $conn->query("INSERT INTO salary_records 
            (employee_id, month, lwp, cl, calculated_salary, pf, professional_tax, tds, another)
            VALUES
            ($emp_id, '$escMonthYear', $lwp, $cl, $final_salary, $pf, $pt, $tds, $another)");
        echo "<p><strong>✔️ Salary inserted successfully.</strong></p>";
    }

    // keep the user's filters on reload
    $qs = "search_name=".urlencode($_POST['search_name'] ?? '')
        ."&department_id=".urlencode($_POST['department_id'] ?? '')
        ."&month=".urlencode($month)
        ."&year=".urlencode($year);
    echo "<meta http-equiv='refresh' content='1;url=single_employee_salary.php?$qs'>";
}

include "footer.php";
?>
