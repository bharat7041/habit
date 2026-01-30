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

// --- Filters & defaults ---
$defaultMonth  = date('Y-m'); // current month in YYYY-MM
$selectedMonth = $_GET['month']         ?? $defaultMonth; // YYYY-MM
$selectedDept  = $_GET['department_id'] ?? '';

// For display only (e.g. "November 2025")
$displayMonth = date('F Y', strtotime($selectedMonth));

// --- Handle form submit (save increments) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_increment'])) {

    // Month stored in DB as YYYY-MM (same as input type="month")
    $effectiveMonthPost = $_POST['month'] ?? $defaultMonth; // YYYY-MM
    $effectiveMonthPost = substr($effectiveMonthPost, 0, 7); // safety

    if (!empty($_POST['emp_id']) && is_array($_POST['emp_id'])) {

        foreach ($_POST['emp_id'] as $index => $empId) {
            $empId = (int)$empId;

            $newSalary = isset($_POST['salary'][$index])
                ? (float)$_POST['salary'][$index]
                : 0;

            $newGross = isset($_POST['gross_salary'][$index])
                ? (float)$_POST['gross_salary'][$index]
                : 0;

            // Skip blank rows
            if ($newSalary <= 0 && $newGross <= 0) {
                continue;
            }

            // Upsert into employee_increments
            // NOTE: effective_month should be VARCHAR(7) or DATE and
            // there should be a UNIQUE key on (employee_id, effective_month)
            $stmt = $conn->prepare("
                INSERT INTO employee_increments (employee_id, effective_month, salary, gross_salary)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    salary      = VALUES(salary),
                    gross_salary = VALUES(gross_salary)
            ");
            $stmt->bind_param("isdd", $empId, $effectiveMonthPost, $newSalary, $newGross);
            $stmt->execute();
        }

        $savedText = date('F Y', strtotime($effectiveMonthPost));
        echo "<p style='color:green;'>Increment data saved for $savedText.</p>";
    }
}

// --- Fetch employees for selected dept ---
// We want the latest increment whose effective_month <= selectedMonth
$where = "1=1";
if (!empty($selectedDept)) {
    $where .= " AND e.department_id = " . (int)$selectedDept;
}

// Escape month string for SQL
$effectiveMonth = $conn->real_escape_string(substr($selectedMonth, 0, 7)); // YYYY-MM

$sql = "
    SELECT 
        e.id,
        e.name,
        d.name AS dept_name,
        e.actual_salary,
        e.gross_salary,
        inc.salary AS inc_salary,
        inc.gross_salary AS inc_gross
    FROM employees e
    JOIN departments d 
        ON e.department_id = d.id
    LEFT JOIN employee_increments inc
        ON inc.employee_id = e.id
       AND inc.effective_month = (
            SELECT MAX(i.effective_month)
            FROM employee_increments i
            WHERE i.employee_id = e.id
              AND i.effective_month <= '$effectiveMonth'
       )
    WHERE $where
    ORDER BY d.name, e.name
";

$result = $conn->query($sql);
?>

<h2>Salary Increment – Effective from <?= htmlspecialchars($displayMonth) ?></h2>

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

        <label style="margin-left:20px;">Effective Month:</label>
        <input type="month" name="month" value="<?= htmlspecialchars($selectedMonth) ?>">

        <button type="submit">Load</button>
    </div>
</form>

<form method="post">
    <!-- store as YYYY-MM -->
    <input type="hidden" name="month" value="<?= htmlspecialchars($selectedMonth) ?>">

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr style="background:#eee;">
            <th>#</th>
            <th>Employee</th>
            <th>Department</th>
            <th>Current Salary</th>
            <th>Current Gross</th>
            <th>New Salary (Increment)</th>
            <th>New Gross (Increment)</th>
        </tr>
        <?php
        $i = 1;
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $i ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['dept_name']) ?></td>
            <td>₹ <?= number_format($row['actual_salary']) ?></td>
            <td>₹ <?= number_format($row['gross_salary']) ?></td>

            <td>
                <input type="hidden" name="emp_id[]" value="<?= (int)$row['id'] ?>">
                <input 
                    type="number" 
                    step="0.01" 
                    name="salary[]" 
                    value="<?= htmlspecialchars(
                        $row['inc_salary'] !== null 
                            ? $row['inc_salary'] 
                            : $row['actual_salary']
                    ) ?>">
            </td>
            <td>
                <input 
                    type="number" 
                    step="0.01" 
                    name="gross_salary[]" 
                    value="<?= htmlspecialchars(
                        $row['inc_gross'] !== null 
                            ? $row['inc_gross'] 
                            : $row['gross_salary']
                    ) ?>">
            </td>
        </tr>
        <?php
                $i++;
            endwhile;
        else:
            echo "<tr><td colspan='7'><em>No employees found for this filter.</em></td></tr>";
        endif;
        ?>
    </table>

    <br>
    <button type="submit" name="save_increment">Save Increment</button>
</form>

<?php include "footer.php"; ?>
