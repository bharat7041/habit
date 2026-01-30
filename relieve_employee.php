<?php include "db.php"; include "header.php"; ?>

<h2>Relieve Employee</h2>

<!-- Filter/Search Form -->
<form method="get" style="margin-bottom: 20px;">
    <label>Search by Name:</label>
    <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" placeholder="Enter employee name">

    <label>Filter by Department:</label>
    <select name="department_id">
        <option value="">All Departments</option>
        <?php
        $res = $conn->query("SELECT * FROM departments");
        while ($row = $res->fetch_assoc()) {
            $selected = ($_GET['department_id'] ?? '') == $row['id'] ? 'selected' : '';
            echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
        }
        ?>
    </select>

    <button type="submit">Filter</button>
</form>

<?php
$search = $_GET['search'] ?? '';
$dept_id = $_GET['department_id'] ?? '';

$query = "SELECT e.*, d.name AS dept_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id WHERE 1";
if ($search) $query .= " AND e.name LIKE '%$search%'";
if ($dept_id) $query .= " AND e.department_id = $dept_id";

$res = $conn->query($query);
?>

<form method="post">
    <label>Select Employee to Relieve:</label>
    <select name="employee_id" required>
        <option value="">-- Select Employee --</option>
        <?php while ($emp = $res->fetch_assoc()): ?>
            <option value="<?= $emp['id'] ?>"><?= $emp['name'] ?> (<?= $emp['designation'] ?>)</option>
        <?php endwhile; ?>
    </select>

    <label>Date of Relieve (DOR):</label>
    <input type="date" name="dor" required>

    <button type="submit" name="relieve">Relieve Employee</button>
</form>

<?php
if (isset($_POST['relieve'])) {
    $emp_id = intval($_POST['employee_id']);
    $dor = $_POST['dor'];

    // Fetch employee info
    $emp = $conn->query("SELECT * FROM employees WHERE id = $emp_id")->fetch_assoc();
    if (!$emp) {
        echo "<p style='color:red;'>Employee not found.</p>";
        include "footer.php";
        exit;
    }

    // Insert into relieved_employees
    $stmt = $conn->prepare("INSERT INTO relieved_employees
        (name, designation, account_number, department_id, bank_name, ifsc, doj, dor,
         basic_salary, agp, da, hra, med_allow, ta, other_allow, gross_salary,
         actual_salary, pf, professional_tax, tds, another)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssssddddddddddddd",
        $emp['name'], $emp['designation'], $emp['account_number'], $emp['department_id'],
        $emp['bank_name'], $emp['ifsc'], $emp['doj'], $dor,
        $emp['basic_salary'], $emp['agp'], $emp['da'], $emp['hra'], $emp['med_allow'],
        $emp['ta'], $emp['other_allow'], $emp['gross_salary'],
        $emp['actual_salary'], $emp['pf'], $emp['professional_tax'], $emp['tds'], $emp['another']
    );
    $stmt->execute();
    $relieved_id = $stmt->insert_id;

    // Copy salary records
    $salary_res = $conn->query("SELECT * FROM salary_records WHERE employee_id = $emp_id");
    while ($s = $salary_res->fetch_assoc()) {
        $conn->query("INSERT INTO relieved_salary_records (employee_id, month, calculated_salary, lwp, pf, professional_tax, tds, another)
                      VALUES ($relieved_id, '{$s['month']}', {$s['calculated_salary']}, {$s['lwp']}, {$s['pf']}, {$s['professional_tax']}, {$s['tds']}, {$s['another']})");
    }

    // Delete original records
    $conn->query("DELETE FROM salary_records WHERE employee_id = $emp_id");
    $conn->query("DELETE FROM employees WHERE id = $emp_id");

    echo "<p style='color:green;'><strong>✅ Employee relieved successfully.</strong></p>";
}

if (isset($_GET['rejoin_id'])) {
    $id = intval($_GET['rejoin_id']);
    $emp = $conn->query("SELECT * FROM relieved_employees WHERE id = $id")->fetch_assoc();
    if ($emp) {
        $stmt = $conn->prepare("INSERT INTO employees
            (name, designation, account_number, department_id, bank_name, ifsc, doj, dor,
             basic_salary, agp, da, hra, med_allow, ta, other_allow, gross_salary,
             actual_salary, pf, professional_tax, tds, another)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssssssddddddddddddd",
            $emp['name'], $emp['designation'], $emp['account_number'], $emp['department_id'],
            $emp['bank_name'], $emp['ifsc'], $emp['doj'], $emp['dor'],
            $emp['basic_salary'], $emp['agp'], $emp['da'], $emp['hra'], $emp['med_allow'],
            $emp['ta'], $emp['other_allow'], $emp['gross_salary'],
            $emp['actual_salary'], $emp['pf'], $emp['professional_tax'], $emp['tds'], $emp['another']
        );
        $stmt->execute();
        $new_emp_id = $stmt->insert_id;

        $salary_res = $conn->query("SELECT * FROM relieved_salary_records WHERE employee_id = $id");
        while ($s = $salary_res->fetch_assoc()) {
            $conn->query("INSERT INTO salary_records (employee_id, month, calculated_salary, lwp, pf, professional_tax, tds, another)
                          VALUES ($new_emp_id, '{$s['month']}', {$s['calculated_salary']}, {$s['lwp']}, {$s['pf']}, {$s['professional_tax']}, {$s['tds']}, {$s['another']})");
        }

        $conn->query("DELETE FROM relieved_salary_records WHERE employee_id = $id");
        $conn->query("DELETE FROM relieved_employees WHERE id = $id");

        echo "<p style='color:blue;'><strong>🔁 Employee reinstated successfully.</strong></p>";
    }
}
?>

<hr>
<h3>📜 Relieved Employees History</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <thead style="background:#444; color:#fff;">
        <tr>
            <th>Name</th>
            <th>Designation</th>
            <th>Department</th>
            <th>DOJ</th>
            <th>DOR</th>
            <th>Relieved At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $res = $conn->query("SELECT r.*, d.name AS dept FROM relieved_employees r LEFT JOIN departments d ON r.department_id = d.id ORDER BY r.dor DESC");
        if ($res->num_rows == 0) echo "<tr><td colspan='7'><em>No relieved employees yet.</em></td></tr>";
        while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $r['name'] ?></td>
            <td><?= $r['designation'] ?></td>
            <td><?= $r['dept'] ?></td>
            <td><?= $r['doj'] ?></td>
            <td><?= $r['dor'] ?></td>
            <td><?= $r['relieved_at'] ?></td>
            <td><a href="?rejoin_id=<?= $r['id'] ?>" onclick="return confirm('Rejoin this employee?')">🔁 Rejoin</a></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "footer.php"; ?>