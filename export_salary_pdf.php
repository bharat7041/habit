<?php
require 'vendor/autoload.php';
include 'db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$month = $_GET['month'] ?? '';
$department_id = $_GET['department_id'] ?? '';
$search = $_GET['search'] ?? '';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isRemoteEnabled', true); // Required for external logo
$dompdf = new Dompdf($options);

$departments_query = "SELECT * FROM departments";
if ($department_id) {
    $departments_query .= " WHERE id = $department_id";
}
$departments = $conn->query($departments_query);

$html = '';

while ($dept = $departments->fetch_assoc()) {
    $dept_name = $dept['name'];
    $dept_ac = $dept['account_number'] ?? 'N/A';
    $sr = 1;

    $total = [
        'gross' => 0, 'pf' => 0, 'pt' => 0, 'tds' => 0,
        'other' => 0, 'cl_days' => 0, 'lwp_amt' => 0, 
        'deduction' => 0, 'net' => 0
    ];

    $html .= "
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2, h3 { text-align: center; margin: 4px 0; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: center; }
        th { background-color: #ecf0f1; font-weight: bold; }
        .page-break { page-break-after: always; }
        .logo { text-align: center; margin-bottom: 10px; }
        .total-row { background-color: #dff0d8; font-weight: bold; }
        .net-salary { color: green; font-weight: bold; }
    </style>
    <div class='logo'>
        <img src='https://habit.vidhyadeepuni.ac.in/media/vd.png' height='60'>
    </div>
    <h2>Salary Report - {$dept_name}" . ($month ? " ({$month})" : "") . "</h2>
    <h3>Account No: {$dept_ac}</h3>
    <table>
        <thead>
            <tr>
                <th>Sr.No.</th>
                <th>Employee</th>
                <th>Gross</th>
                <th>PF</th>
                <th>Pro. Tax</th>
                <th>TDS</th>
                <th>Other</th>
                <th>CL</th> <!-- NEW -->
                <th>LWP</th>
                <th>Total Deduction</th>
                <th>Net Salary</th>
            </tr>
        </thead>
        <tbody>
    ";

    $salary_sources = [
        ["salary_records", "employees"],
        ["relieved_salary_records", "relieved_employees"]
    ];

    foreach ($salary_sources as [$salary_table, $emp_table]) {
        $query = "
            SELECT s.*, e.name, e.gross_salary
            FROM $salary_table s
            JOIN $emp_table e ON s.employee_id = e.id
            WHERE e.department_id = {$dept['id']}
        ";
        if ($search) {
            $query .= " AND e.name LIKE '%" . $conn->real_escape_string($search) . "%'";
        }
        if ($month) {
            $query .= " AND s.month = '" . $conn->real_escape_string($month) . "'";
        }

        $res = $conn->query($query);
        while ($row = $res->fetch_assoc()) {
            $gross = round($row['gross_salary']);
            $pf = round($row['pf']);
            $pt = round($row['professional_tax']);
            $tds = round($row['tds']);
            $other = round($row['another']);
            $cl_days = floatval($row['cl'] ?? 0); // NEW
            $lwp = floatval($row['lwp']);
            $lwp_amt = round($gross / 30 * $lwp);
            $deduction = $pf + $pt + $tds + $other + $lwp_amt;
            $net = $gross - $deduction;

            $total['gross'] += $gross;
            $total['pf'] += $pf;
            $total['pt'] += $pt;
            $total['tds'] += $tds;
            $total['other'] += $other;
            $total['cl_days'] += $cl_days; // NEW
            $total['lwp_amt'] += $lwp_amt;
            $total['deduction'] += $deduction;
            $total['net'] += $net;

            $html .= "
                <tr>
                    <td>{$sr}</td>
                    <td>{$row['name']}</td>
                    <td>₹{$gross}</td>
                    <td>₹{$pf}</td>
                    <td>₹{$pt}</td>
                    <td>₹{$tds}</td>
                    <td>₹{$other}</td>
                    <td>{$cl_days} days</td> <!-- NEW -->
                    <td>{$lwp} (₹{$lwp_amt})</td>
                    <td>₹{$deduction}</td>
                    <td class='net-salary'>₹{$net}</td>
                </tr>
            ";
            $sr++;
        }
    }

    $html .= "
        <tr class='total-row'>
            <td colspan='2'>Total Salary Amount</td>
            <td>₹{$total['gross']}</td>
            <td>₹{$total['pf']}</td>
            <td>₹{$total['pt']}</td>
            <td>₹{$total['tds']}</td>
            <td>₹{$total['other']}</td>
            <td>{$total['cl_days']} days</td> <!-- NEW -->
            <td>₹{$total['lwp_amt']}</td>
            <td>₹{$total['deduction']}</td>
            <td>₹{$total['net']}</td>
        </tr>
    ";

    $html .= "</tbody></table><div class='page-break'></div>";
}

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("salary_report.pdf", ["Attachment" => false]);
exit;
?>
