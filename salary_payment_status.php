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

// --- 1. Read GET filters ---
$selectedDept  = $_GET['department_id'] ?? '';
$selectedMonth = $_GET['month']        ?? '';
$selectedTab   = $_GET['status']       ?? 'pending';
$searchName    = $_GET['search']       ?? '';
$startDate     = $_GET['start_date']   ?? '';
$endDate       = $_GET['end_date']     ?? '';

// --- 2. Fetch distinct months ---
$monthResult = $conn->query("SELECT DISTINCT month FROM salary_records ORDER BY id DESC");
$months = [];
while ($m = $monthResult->fetch_assoc()) {
    $months[] = $m['month'];
}
if (!$selectedMonth && count($months)) {
    $selectedMonth = $months[0];
}

// --- 3. Tab link helper ---
function tabLink($label, $status, $dept, $month, $start, $end, $search, $current) {
    $active = ($current === $status) ? 'active-tab' : '';
    $q = http_build_query([
        'department_id' => $dept,
        'month'         => $month,
        'status'        => $status,
        'start_date'    => $start,
        'end_date'      => $end,
        'search'        => $search,
    ]);
    return "<a href='?{$q}' class='tab {$active}'>{$label}</a>";
}
?>

<style>
.tab {
    display: inline-block;
    padding: 8px 20px;
    border: 1px solid #ccc;
    text-decoration: none;
    margin-right: 5px;
    border-radius: 5px;
    background-color: #f1f1f1;
    color: #333;
    transition: 0.3s;
}
.tab:hover {
    background-color: #ddd;
}
.active-tab {
    background-color: #007bff;
    color: white;
    font-weight: bold;
}
</style>

<h2>Salary Payment Status</h2>

<!-- Filter Form -->
<form method="get" style="margin-bottom: 15px;">
    <input type="hidden" name="status" value="<?= htmlspecialchars($selectedTab) ?>">

    <label>Department:</label>
    <select name="department_id" onchange="this.form.submit()">
        <option value="">-- All Departments --</option>
        <?php
        $dr = $conn->query("SELECT * FROM departments");
        while ($d = $dr->fetch_assoc()) {
            $sel = ($d['id'] == $selectedDept) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($d['id']) . "\" $sel>"
                 . htmlspecialchars($d['name']) . "</option>";
        }
        ?>
    </select>

    &nbsp;&nbsp;

    <label>Month:</label>
    <select name="month" onchange="this.form.submit()">
        <?php foreach ($months as $m): 
            $sel = ($m === $selectedMonth) ? 'selected' : '';
            echo "<option value=\"" . htmlspecialchars($m) . "\" $sel>"
                 . htmlspecialchars($m) . "</option>";
        endforeach; ?>
    </select>

    &nbsp;&nbsp;

    <?php if ($selectedTab === 'paid'): ?>
        <label>From:</label>
        <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
        &nbsp;
        <label>To:</label>
        <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
        &nbsp;&nbsp;
    <?php endif; ?>

    <label>Search Name:</label>
    <input type="text" name="search" value="<?= htmlspecialchars($searchName) ?>" placeholder="Employee name">
    &nbsp;&nbsp;
    <button type="submit">Filter</button>
</form>

<!-- Corrected Export Form -->
<form method="post" action="export_salary_status.php" style="display:inline;">
    <input type="hidden" name="department_id" value="<?= htmlspecialchars($selectedDept) ?>">
    <input type="hidden" name="month" value="<?= htmlspecialchars($selectedMonth) ?>">
    <input type="hidden" name="status" value="<?= htmlspecialchars($selectedTab) ?>">
    <input type="hidden" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
    <input type="hidden" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
    <input type="hidden" name="search" value="<?= htmlspecialchars($searchName) ?>">
    <button type="submit">Export to Excel</button>
</form>

<!-- Tabs -->
<div style="margin: 15px 0;">
    <?= tabLink("All",     "all",     $selectedDept, $selectedMonth, $startDate, $endDate, $searchName, $selectedTab) ?>
    <?= tabLink("Pending", "pending", $selectedDept, $selectedMonth, $startDate, $endDate, $searchName, $selectedTab) ?>
    <?= tabLink("Paid",    "paid",    $selectedDept, $selectedMonth, $startDate, $endDate, $searchName, $selectedTab) ?>
</div>

<!-- Data Table & Pay Date + Remark Update Form -->
<form method="post">
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr style="background:#eee;">
            <th>Employee</th>
            <th>Department</th>
            <th>Code</th>
            <th>RS (₹)</th>
            <th>Another (₹)</th>
            <th>Total (₹)</th>
            <th>Remark</th>
            <th>Pay Date</th>
            <th>Status</th>
        </tr>
        <?php
        // Initialize totals
        $sumDiff = 0;
        $sumAnother = 0;
        $sumTotal = 0;
        $hasRows = false;

        $where = ["s.month='" . $conn->real_escape_string($selectedMonth) . "'"];
        if ($selectedDept !== '') $where[] = "d.id=" . intval($selectedDept);
        if ($selectedTab === 'paid') {
            $where[] = "s.pay_date IS NOT NULL";
            if ($startDate) $where[] = "s.pay_date >= '" . $conn->real_escape_string($startDate) . "'";
            if ($endDate) $where[] = "s.pay_date <= '" . $conn->real_escape_string($endDate) . "'";
        } elseif ($selectedTab === 'pending') {
            $where[] = "(s.pay_date IS NULL OR s.pay_date = '')";
        }
        if ($searchName !== '') {
            $where[] = "e.name LIKE '%" . $conn->real_escape_string($searchName) . "%'";
        }

        $sql = "SELECT s.id AS salary_id, s.pay_date, s.remark, s.another, s.tds, s.pf, s.lwp, s.calculated_salary AS net_salary,
                       e.name, e.actual_salary, e.gross_salary, e.professional_tax, d.name AS dept
                FROM salary_records s
                JOIN employees e ON s.employee_id = e.id
                JOIN departments d ON e.department_id = d.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY e.name ASC";
        $res = $conn->query($sql);

        function encodeCustomSalary($num) {
            $map = ['1'=>'V','2'=>'I','3'=>'M','4'=>'A','5'=>'T','6'=>'H','7'=>'J','8'=>'P','9'=>'D','0'=>'D'];
            return implode('', array_map(fn($d)=> $map[$d] ?? '', str_split((string)$num)));
        }

        while ($r = $res->fetch_assoc()) {
            if ((float)$r['actual_salary'] === (float)$r['gross_salary']) continue;
            $act = (float)$r['actual_salary'];
            $code = encodeCustomSalary((int)$act);
            $net = (float)$r['net_salary'];
            $pt = (float)$r['professional_tax'];
            $oth = (float)$r['another'];
            $lwp = (float)$r['lwp'];
            $tds = (float)$r['tds'];
            $pf = (float)$r['pf'];
            $lwpCut = ($act / 30) * $lwp;
            $diff = $net - ($act - $lwpCut - $pt - $tds - $pf);
            $total = $diff + $oth;
            $rd = (int) round($diff);
            $ro = (int) round($oth);
            $rt = (int) round($total);
            if ($rt === 0) continue;
            $sumDiff += $rd;
            $sumAnother += $ro;
            $sumTotal += $rt;
            $hasRows = true;
            $pd = $r['pay_date'];
            $color = $pd ? 'green' : 'red';
            $text = $pd ? 'Paid' : 'Pending';
            $remarkVal = htmlspecialchars($r['remark'] ?? '');
            echo "<tr>
                    <td>" . htmlspecialchars($r['name']) . "</td>
                    <td>" . htmlspecialchars($r['dept']) . "</td>
                    <td>{$code}</td>
                    <td><strong>₹" . number_format($rd) . "</strong></td>
                    <td>₹" . number_format($ro) . "</td>
                    <td><strong>₹" . number_format($rt) . "</strong></td>
                    <td><input type='text' name='remark[{$r['salary_id']}]' value='{$remarkVal}' placeholder='Enter remark…' style='width:100%;'></td>
                    <td><input type='date' name='pay_date[{$r['salary_id']}]' value='" . htmlspecialchars($pd) . "'></td>
                    <td style='color:#fff;background:{$color};text-align:center;font-weight:bold;'>{$text}</td>
                </tr>";
        }

        if ($hasRows) {
            echo "<tr style='background:#ddd;font-weight:bold;'>
                    <td colspan='3' style='text-align:right;'>Totals:</td>
                    <td>₹" . number_format($sumDiff) . "</td>
                    <td>₹" . number_format($sumAnother) . "</td>
                    <td>₹" . number_format($sumTotal) . "</td>
                    <td></td><td colspan='2'></td>
                </tr>";
        } else {
            echo "<tr><td colspan='9'><em>No records to display.</em></td></tr>";
        }
        ?>
    </table>
    <?php if ($hasRows): ?>
        <br>
        <button type="submit">Update Pay Dates & Remarks</button>
    <?php endif; ?>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_date'])) {
    foreach ($_POST['pay_date'] as $id => $date) {
        $idVal = intval($id);
        $dVal = $date ? "'" . $conn->real_escape_string($date) . "'" : "NULL";
        $sVal = $date ? "'Paid'" : "NULL";
        $rVal = isset($_POST['remark'][$id]) ? "'" . $conn->real_escape_string(trim($_POST['remark'][$id])) . "'" : "NULL";
        $conn->query("UPDATE salary_records SET pay_date = {$dVal}, status = {$sVal}, remark = {$rVal} WHERE id = {$idVal}");
    }
    echo "<p><strong>✅ Pay dates and remarks updated!</strong></p>";
    $qs = http_build_query([
        'department_id' => $selectedDept,
        'month' => $selectedMonth,
        'status' => $selectedTab,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'search' => $searchName,
    ]);
    echo "<meta http-equiv='refresh' content='1;url=?{$qs}'>";
}

include "footer.php";
?>