<?php 
include "db.php"; 
include "header.php"; 

// 1. Read department filter
$selected_id = $_GET['department_id'] ?? '';

// 2. Fetch departments
$deptResult = $conn->query("SELECT * FROM departments");

// 3. Auto-fill only on first GET, and only when actual_salary IS NULL
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filter = $selected_id 
        ? "AND e.department_id=" . intval($selected_id) 
        : "";

    $conn->query("
        UPDATE employees e
        JOIN departments d ON e.department_id=d.id
        SET e.actual_salary = e.gross_salary
        WHERE e.actual_salary IS NULL
        $filter
    ");
}
?>

<h2>Update Actual Salaries</h2>

<!-- Department Filter -->
<form method="get" style="margin-bottom:15px;">
    Filter by Department:
    <select name="department_id" onchange="this.form.submit()">
        <option value="">-- All Departments --</option>
        <?php while ($d = $deptResult->fetch_assoc()): 
            $sel = ($d['id']==$selected_id)?'selected':''; ?>
            <option value="<?= $d['id'] ?>" <?= $sel ?>>
              <?= htmlspecialchars($d['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>
</form>

<!-- Editable Actual Salary Form -->
<form method="post">
    <table border="1" cellpadding="10" cellspacing="0">
        <tr style="background:#eee;">
            <th>Employee</th>
            <th>Department</th>
            <th>Actual Salary (Editable)</th>
        </tr>

        <?php
        // Rewind dept result
        $deptResult->data_seek(0);

        // Build SELECT filter
        $where = $selected_id 
               ? "WHERE e.department_id=" . intval($selected_id) 
               : "";

        $sql = "
            SELECT e.id, e.name, e.actual_salary, d.name AS dept
            FROM employees e
            JOIN departments d ON e.department_id=d.id
            $where
        ";
        $res = $conn->query($sql);
        $hasRows = false;

        while ($r = $res->fetch_assoc()) {
            $hasRows = true;
            // Show blank if truly null, otherwise show value
            $val = is_null($r['actual_salary'])
                 ? ''
                 : $r['actual_salary'];
        ?>
        <tr>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['dept']) ?></td>
            <td>
                <!-- allow any numeric: no min, step="any" -->
                <input 
                  type="number" 
                  name="actual_salary[<?= $r['id'] ?>]" 
                  value="<?= htmlspecialchars($val) ?>" 
                  step="any"
                >
            </td>
        </tr>
        <?php } ?>

        <?php if (!$hasRows): ?>
        <tr>
            <td colspan="3"><em>No employees found.</em></td>
        </tr>
        <?php endif; ?>
    </table>

    <?php if ($hasRows): ?>
    <br>
    <button type="submit">Update Actual Salaries</button>
    <?php endif; ?>
</form>

<?php
// 4. Handle POST – accept zero, negative, decimals
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['actual_salary'])) {
    foreach ($_POST['actual_salary'] as $id => $salary) {
        $id = intval($id);

        // if it's numeric (including negative/zero), use it; otherwise set NULL
        if (is_numeric($salary)) {
            // preserve decimals if provided
            $value = $conn->real_escape_string($salary);
        } else {
            $value = "NULL";
        }

        $conn->query("
            UPDATE employees 
            SET actual_salary = {$value} 
            WHERE id = {$id}
        ");
    }

    echo "<p><strong>✅ Actual salaries updated successfully!</strong></p>";
    // Refresh to same department
    echo "<meta http-equiv='refresh' content='1;url=update_actual_salary.php?department_id={$selected_id}'>";
}

include "footer.php";
?>
