<?php


require "db.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Read POST filters
$selectedDept  = $_POST['department_id'] ?? '';
$selectedMonth = $_POST['month'] ?? '';
$selectedTab   = $_POST['status'] ?? 'all';
$startDate     = $_POST['start_date'] ?? '';
$endDate       = $_POST['end_date'] ?? '';
$searchName    = $_POST['search'] ?? '';

// Build WHERE clause
$where = ["s.month = '" . $conn->real_escape_string($selectedMonth) . "'"];

if (!empty($selectedDept)) {
    $where[] = "d.id = " . intval($selectedDept);
}
if ($selectedTab === 'paid') {
    $where[] = "s.pay_date IS NOT NULL";
    if (!empty($startDate)) $where[] = "s.pay_date >= '" . $conn->real_escape_string($startDate) . "'";
    if (!empty($endDate))   $where[] = "s.pay_date <= '" . $conn->real_escape_string($endDate) . "'";
} elseif ($selectedTab === 'pending') {
    $where[] = "(s.pay_date IS NULL OR s.pay_date = '')";
}
if (!empty($searchName)) {
    $where[] = "e.name LIKE '%" . $conn->real_escape_string($searchName) . "%'";
}

// Final query
$sql = "
    SELECT 
        s.id AS salary_id,
        s.pay_date,
        s.remark,
        s.another,
        s.tds,
        s.pf,
        s.lwp,
        s.calculated_salary AS net_salary,
        e.name,
        e.actual_salary,
        e.gross_salary,
        e.professional_tax,
        d.name AS dept
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE " . implode(" AND ", $where) . "
    ORDER BY e.name ASC
";

$res = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Salary Payment Status");

// Header row
$headers = ['Employee', 'Department', 'Code', 'RS (₹)', 'Another (₹)', 'Total (₹)', 'Remark', 'Pay Date', 'Status'];
$sheet->fromArray($headers, null, 'A1');

// Encoding function
function encodeCustomSalary($num) {
    $map = ['1'=>'V','2'=>'I','3'=>'M','4'=>'A','5'=>'T','6'=>'H','7'=>'J','8'=>'P','9'=>'D','0'=>'D'];
    return implode('', array_map(fn($d) => $map[$d] ?? '', str_split((string)$num)));
}

// Data rows
$rowIndex = 2;
while ($r = $res->fetch_assoc()) {
    if ((float)$r['actual_salary'] === (float)$r['gross_salary']) continue;

    $act    = (float)$r['actual_salary'];
    $code   = encodeCustomSalary((int)$act);
    $net    = (float)$r['net_salary'];
    $pt     = (float)$r['professional_tax'];
    $oth    = (float)$r['another'];
    $lwp    = (float)$r['lwp'];
    $tds    = (float)$r['tds'];
    $pf     = (float)$r['pf'];
    $lwpCut = ($act / 30) * $lwp;

    $diff   = $net - ($act - $lwpCut - $pt - $tds - $pf);
    $total  = $diff + $oth;

    $rd = (int) round($diff);
    $ro = (int) round($oth);
    $rt = (int) round($total);

    if ($rt === 0) continue;

    $statusText = $r['pay_date'] ? 'Paid' : 'Pending';

    $sheet->fromArray([
        $r['name'],
        $r['dept'],
        $code,
        $rd,
        $ro,
        $rt,
        $r['remark'],
        $r['pay_date'],
        $statusText
    ], null, 'A' . $rowIndex);

    $rowIndex++;
}

// Output file
$filename = "salary_status_" . date("Ymd_His") . ".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
