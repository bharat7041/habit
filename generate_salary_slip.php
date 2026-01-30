<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

include "db.php";

$employee_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$month = isset($_GET['month']) ? $_GET['month'] : '';

if ($employee_id <= 0 || empty($month)) {
    die("❌ Missing employee ID or month.");
}

$query = "
    SELECT s.*, e.name AS employee_name, e.designation, 
           e.basic_salary, e.agp, e.da, e.hra, e.med_allow, e.ta, e.other_allow, e.gross_salary,
           d.name AS department
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE s.employee_id = $employee_id AND s.month = '" . $conn->real_escape_string($month) . "'
";

$result = $conn->query($query);
if (!$result || $result->num_rows == 0) {
    die("❌ No salary record found.");
}

$row = $result->fetch_assoc();

function nf($val) {
    return '&#8377; ' . round($val);
}

$gross = round($row['gross_salary']);
$lwp = floatval($row['lwp']);
$cl  = floatval($row['cl'] ?? 0); // NEW
$lwp_deduction = round($gross / 30 * $lwp);

$pf = round($row['pf']);
$pt = round($row['professional_tax']);
$tds = round($row['tds']);
$another = round($row['another']);

$net_before_pt = round($row['calculated_salary']);
if (($net_before_pt - $pt) < 12000) {
    $pt = 0;
}

$total_deduction = $pf + $pt + $tds + $another + $lwp_deduction;
$net_salary = $gross - $total_deduction;
$date = date("d-m-Y");

$main_logo = 'https://habit.vidhyadeepuni.ac.in/media/vd.png';
$watermark = 'https://habit.vidhyadeepuni.ac.in/media/logo.png';

$html = '
<style>
    @page { margin: 20px; }
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
        color: #2c3e50;
        padding: 20px;
        position: relative;
    }
    .watermark {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0.10;
        width: 70%;
        z-index: 1;
    }
    .container {
        border: 2px solid #000;
        border-radius: 10px;
        padding: 20px;
        background: white;
        position: relative;
        z-index: -1;
    }
    h2 {
        text-align: center;
        font-size: 20px;
        margin: 10px 0;
        border-bottom: 1px solid #ccc;
        padding-bottom: 4px;
        letter-spacing: 1px;
    }
    .meta, .salary {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }
    .meta td, .salary td, .salary th {
        border: 1px solid #999;
        padding: 6px 8px;
    }
    .salary th {
        background: #ecf0f1;
        text-align: left;
        font-weight: bold;
    }
    .salary td:first-child, .salary td:nth-child(3) {
        font-weight: bold;
    }
    .summary {
        margin-top: 12px;
        font-weight: bold;
        font-size: 14px;
        background: #54bcb5;
        color: white;
        padding: 10px;
        border-radius: 4px;
        text-align: center;
    }
    .sign {
        margin-top: 30px;
        text-align: right;
        font-weight: bold;
    }
</style>

<div class="watermark">
    <img src="' . $watermark . '" style="width: 100%;">
</div>

<div class="container">

    <table width="100%" style="margin-bottom: 10px;">
        <tr>
            <td width="30%" align="left">
                <img src="' . $main_logo . '" style="height: 80px;">
            </td>
            <td width="70%" align="right" style="text-align: right; font-size: 14px; font-weight: bold; line-height: 1.5;">
                ' . $row['department'] . '<br>
                At & Po: Anita (Kim), Ta: Olpad, Dist: Surat-394110
            </td>
        </tr>
    </table>

    <h2>SALARY SLIP</h2>
    <div style="text-align:right; font-weight:bold;">Date: ' . $date . '</div>

    <table class="meta">
        <tr>
            <td><strong>Faculty Name:</strong> <span style="font-weight: bold;">' . $row['employee_name'] . '</span></td>
            <td><strong>Designation:</strong> ' . $row['designation'] . '</td>
            <td><strong>Month:</strong> ' . $row['month'] . '</td>
            <td><strong>CL:</strong> ' . $cl . ' Days</td> <!-- NEW -->
            <td><strong>LWP:</strong> ' . $lwp . ' Days</td>
        </tr>
    </table>

    <table class="salary">
        <tr>
            <th>Earnings</th><th>Amount</th>
            <th>Deductions</th><th>Amount</th>
        </tr>
        <tr><td>Basic</td><td>' . nf($row['basic_salary']) . '</td><td>PF</td><td>' . nf($pf) . '</td></tr>
        <tr><td>AGP</td><td>' . nf($row['agp']) . '</td><td>Pro. Tax</td><td>' . nf($pt) . '</td></tr>
        <tr><td>DA</td><td>' . nf($row['da']) . '</td><td>TDS</td><td>' . nf($tds) . '</td></tr>
        <tr><td>HRA</td><td>' . nf($row['hra']) . '</td><td>Another</td><td>' . nf($another) . '</td></tr>
        <tr><td>Medical</td><td>' . nf($row['med_allow']) . '</td><td>LWP Deduction</td><td>' . nf($lwp_deduction) . '</td></tr>
        <tr><td>Travelling</td><td>' . nf($row['ta']) . '</td><td></td><td></td></tr>
        <tr><td>Other</td><td>' . nf($row['other_allow']) . '</td><td></td><td></td></tr>
        <tr><th>Gross Salary</th><th>' . nf($gross) . '</th><th>Total Deduction</th><th>' . nf($total_deduction) . '</th></tr>
    </table>

    <div class="summary">Net Salary: ' . nf($net_salary) . '</div>
    <div class="sign">Signature: ___________________</div>
</div>';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$filename = "Salary_Slip_{$row['employee_name']}_{$row['month']}.pdf";
$dompdf->stream($filename, ["Attachment" => true]);
exit;
