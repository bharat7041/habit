<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

session_start();
include 'db.php';

// — Access control —
if (!isset($_SESSION['position']) || $_SESSION['position'] !== 'admin') {
    http_response_code(403);
    exit('⛔ Access Denied');
}

// — Determine month to export —
$selectedMonth = $_POST['month'] ?? ($_GET['month'] ?? date('Y-m'));
$monthString   = date('F Y', strtotime($selectedMonth));

// — Create new spreadsheet —
$spreadsheet = new Spreadsheet();

// — Fetch all departments that have data for this month —
$sqlDept = "
    SELECT DISTINCT d.id, d.name
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    JOIN departments d ON e.department_id = d.id
    WHERE s.month = '" . $conn->real_escape_string($monthString) . "'
";
$deptResult = $conn->query($sqlDept);

$sheetIndex = 0;
while ($dept = $deptResult->fetch_assoc()) {
    $deptId   = intval($dept['id']);
    // Excel sheet titles must be ≤31 chars and can’t contain certain chars
    $deptName = substr(preg_replace('/[\\\/:\?\*\[\]]/', '_', $dept['name']), 0, 31);

    // Select or create sheet
    if ($sheetIndex === 0) {
        $sheet = $spreadsheet->getActiveSheet();
    } else {
        $sheet = $spreadsheet->createSheet();
    }
    // Title the sheet as the department name
    $sheet->setTitle($deptName ?: 'Sheet' . ($sheetIndex + 1));

    // — Header row —
    $headers = [
    'A1'=>'Employee',
    'B1'=>'Date of Joining',
    'C1'=>'Department',
    'D1'=>'Month',
    'E1'=>'Salary',
    'F1'=>'Gross Salary',
    'G1'=>'Net Salary',
    'H1'=>'Professional Tax',
    'I1'=>'PF Deduction',
    'J1'=>'LWP (days)',
    'K1'=>'LWP Deduction',
    'L1'=>'TDS Deduction',
    'M1'=>'Difference',
];

    foreach ($headers as $cell => $text) {
    $sheet->setCellValue($cell, $text);
    $sheet->getStyle($cell)->getFont()->setBold(true);
    $sheet->getColumnDimension(substr($cell, 0, 1))->setAutoSize(true);
}

    // — Prepare to accumulate totals —
    $totals = [
        'act'   => 0,
        'gross' => 0,
        'net'   => 0,
        'tax'   => 0,
        'pf'    => 0,
        'lwpAmt'=> 0,
        'tds'   => 0,
        'diff'  => 0,
    ];

    // — Fetch each employee’s record for this department/month —
    $sqlData = "
    SELECT
        e.name,
        e.doj,
        e.actual_salary,
        e.gross_salary,
        s.calculated_salary AS net_salary,
        e.professional_tax,
        s.pf,
        s.lwp,
        s.tds
    FROM salary_records s
    JOIN employees e ON s.employee_id = e.id
    WHERE s.month = '" . $conn->real_escape_string($monthString) . "'
      AND e.department_id = {$deptId}
    ORDER BY e.name
";

    $resData = $conn->query($sqlData);

    $rowNum = 2;
    while ($row = $resData->fetch_assoc()) {
        $act    = round($row['actual_salary']);
        $gross  = round($row['gross_salary']);
        $net    = round($row['net_salary']);
        $tax    = round($row['professional_tax']);
        $pf     = round($row['pf']);
        $lwp    = floatval($row['lwp']);
        $tds    = round($row['tds']);
        $lwpCut = round(($act / 30) * $lwp);
        // include TDS in diff calculation
        $diff   = round($net - ($act - $lwpCut - $tax - $pf - $tds));

        // skip rows with zero difference
        if ($diff === 0) {
            continue;
        }

        // — Write data —
        $sheet->setCellValue("A{$rowNum}", $row['name']);
$sheet->setCellValue("B{$rowNum}", $row['doj']);
$sheet->setCellValue("C{$rowNum}", $dept['name']);
$sheet->setCellValue("D{$rowNum}", $monthString);
$sheet->setCellValue("E{$rowNum}", $act);
$sheet->setCellValue("F{$rowNum}", $gross);
$sheet->setCellValue("G{$rowNum}", $net);
$sheet->setCellValue("H{$rowNum}", $tax);
$sheet->setCellValue("I{$rowNum}", $pf);
$sheet->setCellValue("J{$rowNum}", $lwp);
$sheet->setCellValue("K{$rowNum}", $lwpCut);
$sheet->setCellValue("L{$rowNum}", $tds);
$sheet->setCellValue("M{$rowNum}", $diff);


        // — Accumulate totals —
        $totals['act']   += $act;
        $totals['gross'] += $gross;
        $totals['net']   += $net;
        $totals['tax']   += $tax;
        $totals['pf']    += $pf;
        $totals['lwpAmt']+= $lwpCut;
        $totals['tds']   += $tds;
        $totals['diff']  += $diff;

        $rowNum++;
    }

    // — Totals row —
    $sheet->setCellValue("A{$rowNum}", 'Total');
$sheet->setCellValue("E{$rowNum}", $totals['act']);
$sheet->setCellValue("F{$rowNum}", $totals['gross']);
$sheet->setCellValue("G{$rowNum}", $totals['net']);
$sheet->setCellValue("H{$rowNum}", $totals['tax']);
$sheet->setCellValue("I{$rowNum}", $totals['pf']);
$sheet->setCellValue("K{$rowNum}", $totals['lwpAmt']);
$sheet->setCellValue("L{$rowNum}", $totals['tds']);
$sheet->setCellValue("M{$rowNum}", $totals['diff']);
$sheet->getStyle("A{$rowNum}:M{$rowNum}")->getFont()->setBold(true);


    // — Hide columns B through K so only A & L remain visible —
    foreach (range('C', 'L') as $col) {
    $sheet->getColumnDimension($col)->setVisible(false);
}
$sheet->getColumnDimension('A')->setAutoSize(true);
$sheet->getColumnDimension('B')->setAutoSize(true);
$sheet->getColumnDimension('M')->setAutoSize(true);


    $sheetIndex++;
}

// — Make sure first sheet is active again —
$spreadsheet->setActiveSheetIndex(0);

// — Send to browser as download —
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="salary_difference_' . date('Ymd_His') . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
