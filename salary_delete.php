<?php
// salary_delete.php

session_start();
include "db.php";
include "header.php";

// — Access control —
if (!isset($_SESSION['position'])) {
    echo "<h3 style='color:red;'>⛔ Access Denied</h3>";
    include "footer.php";
    exit;
}

// — Handle deletion if requested —
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delId = intval($_POST['delete_id']);
    if ($conn->query("DELETE FROM salary_records WHERE id = {$delId}")) {
        $message = "✅ Record #{$delId} deleted successfully.";
    } else {
        $message = "❌ Failed to delete record #{$delId}.";
    }
}

// — Read filters from GET —
$selectedDept   = $_GET['department_id'] ?? '';
$selectedMonth  = $_GET['month']         ?? '';
$searchName     = $_GET['search']        ?? '';

// — Fetch departments for the dropdown —
$deptRes = $conn->query("SELECT id,name FROM departments ORDER BY name");
$departments = $deptRes->fetch_all(MYSQLI_ASSOC);

// — Fetch distinct months already in salary_records —
$monthRes = $conn->query("SELECT DISTINCT month FROM salary_records ORDER BY month DESC");
$months = $monthRes->fetch_all(MYSQLI_ASSOC);
?>

<h2>Delete Salary Records</h2>

<?php if ($message): ?>
    <p style="font-weight:bold;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<!-- Filter Form -->
<form method="get" style="margin-bottom:20px; display:flex;align-items:center;gap:1rem;">
    <div>
        <label>Department:</label>
        <select name="department_id">
            <option value="">-- All --</option>
            <?php foreach ($departments as $d): 
                $sel = ($d['id']==$selectedDept)?'selected':''; ?>
                <option value="<?= $d['id'] ?>" <?= $sel ?>>
                    <?= htmlspecialchars($d['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Month:</label>
        <select name="month">
            <option value="">-- All --</option>
            <?php foreach ($months as $m):
                $sel = ($m['month']==$selectedMonth)?'selected':''; ?>
                <option value="<?= htmlspecialchars($m['month']) ?>" <?= $sel ?>>
                    <?= htmlspecialchars($m['month']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Employee Name:</label>
        <input type="text" name="search" placeholder="Search…" 
               value="<?= htmlspecialchars($searchName) ?>">
    </div>
    <div>
        <button type="submit">Filter</button>
    </div>
</form>

<?php
// — Build main query with filters —
$where = ["1=1"];
if ($selectedDept !== '') {
    $where[] = "e.department_id = " . intval($selectedDept);
}
if ($selectedMonth !== '') {
    $where[] = "s.month = '" . $conn->real_escape_string($selectedMonth) . "'";
}
if ($searchName !== '') {
    $where[] = "e.name LIKE '%" . $conn->real_escape_string($searchName) . "%'";
}

$sql = "
    SELECT
      s.id            AS record_id,
      e.name          AS employee,
      d.name          AS department,
      s.month         AS month,
      s.calculated_salary AS net_salary
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY s.month DESC, e.name ASC
";

$res = $conn->query($sql);

// — Display results —
if ($res->num_rows === 0): ?>
    <p><em>No records found for the chosen filters.</em></p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr style="background:#eee;">
            <th>ID</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Month</th>
            <th>Net Salary (₹)</th>
            <th>Action</th>
        </tr>
    <?php while ($row = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $row['record_id'] ?></td>
            <td><?= htmlspecialchars($row['employee']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td><?= htmlspecialchars($row['month']) ?></td>
            <td>₹ <?= number_format($row['net_salary']) ?></td>
            <td>
                <form method="post" style="display:inline;" 
                      onsubmit="return confirm('Delete record #<?= $row['record_id'] ?>?');">
                    <input type="hidden" name="delete_id" 
                           value="<?= $row['record_id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </table>
<?php endif;

include "footer.php";
?>
