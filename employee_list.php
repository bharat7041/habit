<?php include "db.php"; include "header.php"; ?>

<h2>All Employee Details</h2>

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
    <a href="export_employees_excel.php?search=<?= urlencode($_GET['search'] ?? '') ?>&department_id=<?= urlencode($_GET['department_id'] ?? '') ?>" target="_blank" style="margin-left:10px; background:#28a745; color:#fff; padding:6px 12px; text-decoration:none; border-radius:4px;">Export to Excel</a>
</form>

<table border="1" cellpadding="8" cellspacing="0">
    <thead style="background:#18457A; color:#fff;">
        <tr>
            <th>Name</th>
            <th>Designation</th>
            <th>Account No.</th>
            <th>Bank Name</th>
            <th>IFSC</th>
            <th>DOJ</th>
            <th>Department</th>
            <th>Action</th>
            <th>Basic</th>
            <th>AGP</th>
            <th>DA</th>
            <th>HRA</th>
            <th>Medical</th>
            <th>T.A.</th>
            <th>Other Allow.</th>
            <th>Gross Salary</th>
            <th>PF</th>
            <th>Pro. Tax</th>
            <th>TDS</th>
            <th>Another</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $search = $_GET['search'] ?? '';
        $dept_id = $_GET['department_id'] ?? '';

        $query = "SELECT e.*, d.name AS dept_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id WHERE 1";
        if ($search) $query .= " AND e.name LIKE '%$search%'";
        if ($dept_id) $query .= " AND e.department_id = $dept_id";

        $res = $conn->query($query);
        if ($res->num_rows == 0) {
            echo "<tr><td colspan='21'><em>No employees found.</em></td></tr>";
        }

        while ($emp = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$emp['name']}</td>
                <td>{$emp['designation']}</td>
                <td>{$emp['account_number']}</td>
                <td>{$emp['bank_name']}</td>
                <td>{$emp['ifsc']}</td>
                <td>{$emp['doj']}</td>
                <td>{$emp['dept_name']}</td>
                <td><a href='edit_employee.php?id={$emp['id']}' style='color:#fff; background:#18457A; padding:5px 10px; text-decoration:none; border-radius:4px;'>Edit</a></td>
                <td>₹ " . round($emp['basic_salary']) . "</td>
                <td>₹ " . round($emp['agp']) . "</td>
                <td>₹ " . round($emp['da']) . "</td>
                <td>₹ " . round($emp['hra']) . "</td>
                <td>₹ " . round($emp['med_allow']) . "</td>
                <td>₹ " . round($emp['ta']) . "</td>
                <td>₹ " . round($emp['other_allow']) . "</td>
                <td><strong>₹ " . round($emp['gross_salary']) . "</strong></td>
                <td>₹ " . round($emp['pf']) . "</td>
                <td>₹ " . round($emp['professional_tax']) . "</td>
                <td>₹ " . round($emp['tds']) . "</td>
                <td>₹ " . round($emp['another']) . "</td>
            </tr>";
        }
        ?>
    </tbody>
</table>

<?php include "footer.php"; ?>
