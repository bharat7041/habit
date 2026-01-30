<?php include "header.php"; ?>

<?php include "db.php"; ?>
<form method="post">
    Select Employee:
    <select name="employee_id">
        <?php
        $result = $conn->query("SELECT * FROM employees");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['name']}</option>";
        }
        ?>
    </select><br>
    Month: <input type="text" name="month" placeholder="May 2025" required><br>
    LWP Days: <input type="number" name="lwp" value="0" required><br>
    <button type="submit">Calculate & Save</button>
</form>
<?php
if ($_POST) {
    $id = $_POST['employee_id'];
    $month = $_POST['month'];
    $lwp = $_POST['lwp'];
    $salary = $conn->query("SELECT salary FROM employees WHERE id=$id")->fetch_assoc()['salary'];
    $deduction = ($salary / 30) * $lwp;
    $final_salary = $salary - $deduction;
    $conn->query("INSERT INTO salary_records (employee_id, month, lwp, calculated_salary) VALUES ($id, '$month', $lwp, $final_salary)");
    echo "Salary saved: ₹" . round($final_salary, 2);
}
?>
<?php include "footer.php"; ?>