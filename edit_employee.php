<?php include "db.php"; include "header.php";

if (!isset($_GET['id'])) {
    echo "<p><strong>❌ No employee selected to edit.</strong></p>";
    include "footer.php";
    exit;
}

$emp_id = intval($_GET['id']);
$emp = $conn->query("SELECT * FROM employees WHERE id = $emp_id")->fetch_assoc();
if (!$emp) {
    echo "<p><strong>❌ Employee not found.</strong></p>";
    include "footer.php";
    exit;
}
?>

<h2>Edit Employee</h2>

<style>
    .form-group { margin-bottom: 15px; }
    label { display: inline-block; width: 200px; font-weight: bold; vertical-align: top; }
    input, select { width: 250px; padding: 6px; }
    fieldset { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
    legend { font-size: 1.1em; font-weight: bold; }
    .action-buttons { margin-top: 20px; }
</style>

<form method="post" id="employeeForm">
    <fieldset>
        <legend>Basic Info</legend>
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" value="<?= $emp['name'] ?>" required>
        </div>
        <div class="form-group">
            <label>Designation:</label>
            <input type="text" name="designation" value="<?= $emp['designation'] ?>" required>
        </div>
        <div class="form-group">
            <label>Department:</label>
            <select name="department_id" required>
                <option value="">Select Department</option>
                <?php
                $res = $conn->query("SELECT * FROM departments");
                while ($row = $res->fetch_assoc()) {
                    $selected = ($emp['department_id'] == $row['id']) ? 'selected' : '';
                    echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Account Number:</label>
            <input type="text" name="account_number" value="<?= $emp['account_number'] ?>" required>
        </div>
        <div class="form-group">
            <label>Bank Name:</label>
            <input type="text" name="bank_name" value="<?= $emp['bank_name'] ?>" required>
        </div>
        <div class="form-group">
            <label>IFSC:</label>
            <input type="text" name="ifsc" value="<?= $emp['ifsc'] ?>" required>
        </div>
        <div class="form-group">
            <label>Date of Joining (DOJ):</label>
            <input type="date" name="doj" value="<?= $emp['doj'] ?>" required>
        </div>
    </fieldset>

    <fieldset>
        <legend>Salary Components</legend>
        <?php
        $fields = [
            "basic_salary" => "Basic Salary",
            "agp" => "AGP",
            "da" => "DA",
            "hra" => "HRA",
            "med_allow" => "Medical Allowance",
            "ta" => "T.A.",
            "other_allow" => "Other Allowance",
            "gross_salary" => "Gross Salary",
            "actual_salary" => "Actual Salary"
        ];
        foreach ($fields as $name => $label) {
            $readonly = in_array($name, ["da", "hra", "med_allow", "gross_salary"]) ? "readonly" : "";
            $type = ($name === "actual_salary") ? "hidden" : "number";
            echo "<div class='form-group'" . ($type == "hidden" ? " style='display:none;'" : "") . ">
                    <label>$label:</label>
                    <input type='$type' step='0.01' name='$name' id='$name' value='{$emp[$name]}' $readonly>
                </div>";
        }
        ?>
    </fieldset>

    <fieldset>
        <legend>Fixed Deductions</legend>
        <div class="form-group">
            <label>PF:</label>
            <input type="number" step="0.01" name="pf" value="<?= $emp['pf'] ?>">
        </div>
        <div class="form-group">
            <label>Professional Tax:</label>
            <input type="number" step="0.01" name="professional_tax" value="<?= $emp['professional_tax'] ?>">
        </div>
        <div class="form-group">
            <label>TDS:</label>
            <input type="number" step="0.01" name="tds" value="<?= $emp['tds'] ?>">
        </div>
        <div class="form-group">
            <label>Another:</label>
            <input type="number" step="0.01" name="another" value="<?= $emp['another'] ?>">
        </div>
    </fieldset>

    <div class="action-buttons">
        <button type="submit">Update Employee</button>
        <a href="employee_list.php" style="margin-left:10px;"><button type="button">⬅️ Back</button></a>
        <a href="delete_employee.php?id=<?= $emp_id ?>" onclick="return confirm('Are you sure you want to delete this employee?');" style="margin-left:10px;">
            <button type="button" style="background-color: crimson;">🗑️ Delete</button>
        </a>
    </div>
</form>

<script>
function calculateAllowances() {
    let basic = parseFloat(document.getElementById('basic_salary').value) || 0;
    let agp = parseFloat(document.getElementById('agp').value) || 0;
    let total = basic + agp;
    let da = total * 0.32;
    let hra = total * 0.30;
    let med = total * 0.10;
    document.getElementById('da').value = da.toFixed(2);
    document.getElementById('hra').value = hra.toFixed(2);
    document.getElementById('med_allow').value = med.toFixed(2);
    let ta = parseFloat(document.getElementById('ta').value) || 0;
    let other = parseFloat(document.getElementById('other_allow').value) || 0;
    let gross = total + da + hra + med + ta + other;
    document.getElementById('gross_salary').value = gross.toFixed(2);
    document.getElementById('actual_salary').value = gross.toFixed(2);
}

['basic_salary', 'agp', 'ta', 'other_allow'].forEach(id => {
    document.getElementById(id).addEventListener('input', calculateAllowances);
});

// prevent form submit on Enter - keep as you had
document.getElementById('employeeForm').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') e.preventDefault();
});

// run once on load so fields have values even if user doesn't touch them
window.addEventListener('load', calculateAllowances);
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // sanitize / cast inputs, provide safe defaults
    $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
    $designation = $conn->real_escape_string(trim($_POST['designation'] ?? ''));
    $dept_id = intval($_POST['department_id'] ?? 0);
    $account_number = $conn->real_escape_string(trim($_POST['account_number'] ?? ''));
    $bank_name = $conn->real_escape_string(trim($_POST['bank_name'] ?? ''));
    $ifsc = $conn->real_escape_string(trim($_POST['ifsc'] ?? ''));
    $doj = $conn->real_escape_string(trim($_POST['doj'] ?? ''));

    // numeric values - cast to float and default to 0
    $basic_salary = floatval($_POST['basic_salary'] ?? 0);
    $agp = floatval($_POST['agp'] ?? 0);
    // calculate server-side to avoid relying solely on client JS
    $total = $basic_salary + $agp;
    $da = $total * 0.32;
    $hra = $total * 0.30;
    $med_allow = $total * 0.10;

    $ta = floatval($_POST['ta'] ?? 0);
    $other_allow = floatval($_POST['other_allow'] ?? 0);

    $gross_salary = $total + $da + $hra + $med_allow + $ta + $other_allow;
    $actual_salary = $gross_salary; // or apply post-deduction logic if needed

    $pf = floatval($_POST['pf'] ?? 0);
    $pt = floatval($_POST['professional_tax'] ?? 0);
    $tds = floatval($_POST['tds'] ?? 0);
    $another = floatval($_POST['another'] ?? 0);

    // prepare statement (safe and reliable)
    $sql = "UPDATE employees SET
                name = ?, designation = ?, account_number = ?, department_id = ?,
                bank_name = ?, ifsc = ?, doj = ?,
                pf = ?, professional_tax = ?, tds = ?, another = ?,
                basic_salary = ?, agp = ?, da = ?, hra = ?, med_allow = ?,
                ta = ?, other_allow = ?, gross_salary = ?, actual_salary = ?
            WHERE id = ?";

    // make sure mysqli reports errors while debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($stmt = $conn->prepare($sql)) {
    // correct types string (21 types for 21 variables)
    $types = "sssisssdddddddddddddi";
    $stmt->bind_param(
        $types,
        $name,
        $designation,
        $account_number,
        $dept_id,
        $bank_name,
        $ifsc,
        $doj,
        $pf,
        $pt,
        $tds,
        $another,
        $basic_salary,
        $agp,
        $da,
        $hra,
        $med_allow,
        $ta,
        $other_allow,
        $gross_salary,
        $actual_salary,
        $emp_id
    );

    if ($stmt->execute()) {
        echo "<p><strong>✅ Employee updated successfully!</strong></p>";
        $emp = $conn->query("SELECT * FROM employees WHERE id = $emp_id")->fetch_assoc();
    } else {
        echo "<p><strong>❌ Update failed:</strong> " . htmlspecialchars($stmt->error) . "</p>";
    }
    $stmt->close();
} else {
    echo "<p><strong>❌ Query prepare failed:</strong> " . htmlspecialchars($conn->error) . "</p>";
}
}

include "footer.php"; ?>