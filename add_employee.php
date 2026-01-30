<?php
include "db.php";
include "header.php";

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

?>

<h2>Add New Employee</h2>

<style>
    .form-group { margin-bottom: 15px; }
    label { display: inline-block; width: 200px; font-weight: bold; vertical-align: top; }
    input, select { width: 250px; padding: 6px; }
    fieldset { margin-bottom: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
    legend { font-size: 1.1em; font-weight: bold; }
</style>

<form method="post" action="" id="employeeForm">
    <fieldset>
        <legend>Basic Info</legend>
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Designation:</label>
            <input type="text" name="designation" required>
        </div>
        <div class="form-group">
            <label>Department:</label>
            <select name="department_id" required>
                <option value="">Select Department</option>
                <?php
                $res = $conn->query("SELECT * FROM departments");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Account Number:</label>
            <input type="text" name="account_number" required>
        </div>
        <div class="form-group">
            <label>Bank Name:</label>
            <input type="text" name="bank_name" value="Bank of Baroda">
        </div>
        <div class="form-group">
            <label>IFSC:</label>
            <input type="text" name="ifsc" value="BARB0KIMXXX">
        </div>
        <div class="form-group">
            <label>Date of Joining:</label>
            <input type="date" name="doj">
        </div>
    </fieldset>

    <fieldset>
        <legend>Salary Components</legend>
        <div class='form-group'>
            <label>Basic Salary:</label>
            <input type='number' step='0.01' name='basic_salary' id='basic_salary' value='0'>
        </div>
        <div class='form-group'>
            <label>AGP:</label>
            <input type='number' step='0.01' name='agp' id='agp' value='0'>
        </div>
        <div class='form-group'>
            <label>DA:</label>
            <input type='number' step='0.01' name='da' id='da' value='0' readonly>
        </div>
        <div class='form-group'>
            <label>HRA:</label>
            <input type='number' step='0.01' name='hra' id='hra' value='0' readonly>
        </div>
        <div class='form-group'>
            <label>Medical Allowance:</label>
            <input type='number' step='0.01' name='med_allow' id='med_allow' value='0' readonly>
        </div>
        <div class='form-group'>
            <label>T.A.:</label>
            <input type='number' step='0.01' name='ta' value='0'>
        </div>
        <div class='form-group'>
            <label>Other Allowance:</label>
            <input type='number' step='0.01' name='other_allow' value='0'>
        </div>
    </fieldset>

    <fieldset>
        <legend>Fixed Deductions</legend>
        <div class="form-group">
            <label>PF:</label>
            <input type="number" step="0.01" name="pf" value="0">
        </div>
        <div class="form-group">
            <label>Professional Tax:</label>
            <input type="number" step="0.01" name="professional_tax" value="200">
        </div>
        <div class="form-group">
            <label>TDS:</label>
            <input type="number" step="0.01" name="tds" value="0">
        </div>
        <div class="form-group">
            <label>Another:</label>
            <input type="number" step="0.01" name="another" value="0">
        </div>
    </fieldset>

    <button type="submit">Add Employee</button>
</form>

<script>
function calculateAllowances() {
    let basic = parseFloat(document.getElementById('basic_salary').value) || 0;
    let agp = parseFloat(document.getElementById('agp').value) || 0;
    let total = basic + agp;
    document.getElementById('da').value = (total * 0.32).toFixed(2);
    document.getElementById('hra').value = (total * 0.30).toFixed(2);
    document.getElementById('med_allow').value = (total * 0.10).toFixed(2);
}

['basic_salary', 'agp'].forEach(id => {
    document.getElementById(id).addEventListener('input', calculateAllowances);
});

// 👇 Commented to allow enter key (you can re-enable later if needed)
// document.getElementById('employeeForm').addEventListener('keydown', function(e) {
//     if (e.key === 'Enter') {
//         e.preventDefault();
//     }
// });
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
    $stmt = $conn->prepare("INSERT INTO employees 
        (name, designation, account_number, bank_name, ifsc, doj, salary, department_id, pf, professional_tax, tds, another, 
         basic_salary, agp, da, hra, med_allow, ta, other_allow, gross_salary, actual_salary) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $account_number = $_POST['account_number'];
    $bank_name = $_POST['bank_name'];
    $ifsc = $_POST['ifsc'];
    $doj = $_POST['doj'];
    $department_id = $_POST['department_id'];

    $basic_salary = floatval($_POST['basic_salary']);
    $agp = floatval($_POST['agp']);
    $da = floatval($_POST['da']);
    $hra = floatval($_POST['hra']);
    $med_allow = floatval($_POST['med_allow']);
    $ta = floatval($_POST['ta']);
    $other_allow = floatval($_POST['other_allow']);

    $pf = floatval($_POST['pf']);
    $professional_tax = floatval($_POST['professional_tax']);
    $tds = floatval($_POST['tds']);
    $another = floatval($_POST['another']);

    $gross_salary = $basic_salary + $agp + $da + $hra + $med_allow + $ta + $other_allow;
    $fixed_salary = $gross_salary;
    $actual_salary = $gross_salary;

$stmt->bind_param("ssssssddddddddddddddd", 
    $name, $designation, $account_number, $bank_name, $ifsc, $doj,
    $fixed_salary, $department_id, $pf, $professional_tax, $tds, $another,
    $basic_salary, $agp, $da, $hra, $med_allow, $ta, $other_allow,
    $gross_salary, $actual_salary);


    if ($stmt->execute()) {
        echo "<p><strong>✅ Employee added successfully!</strong></p>";
    } else {
        echo "<p><strong>❌ Error:</strong> " . $stmt->error . "</p>";
    }
    $stmt->close();
}

include "footer.php";
?>
