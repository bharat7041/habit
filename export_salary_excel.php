<?php
require 'vendor/autoload.php';
include 'db.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

$spreadsheet = new Spreadsheet();

$centerAlign = ['horizontal' => Alignment::HORIZONTAL_CENTER];
$thin = Border::BORDER_THIN;
$borderStyle = ['borders' => ['allBorders' => ['borderStyle' => $thin]]];

$month = $_GET['month'] ?? '';
$search = $_GET['search'] ?? '';
$department_id = $_GET['department_id'] ?? '';

$departments = $conn->query("SELECT * FROM departments");
$sheetIndex = 0;

while ($dept = $departments->fetch_assoc()) {
    // Create or select the sheet
    $sheet = $sheetIndex === 0
        ? $spreadsheet->getActiveSheet()
        : $spreadsheet->createSheet();

    $sheet->setTitle(substr($dept['name'], 0, 31));
    $dept_ac = $dept['account_number'] ?? 'N/A';

    // Header rows
    $sheet->mergeCells('A1:W1');
    $sheet->setCellValue('A1', strtoupper($dept['name']));
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1')->getAlignment()->applyFromArray($centerAlign);

    $sheet->mergeCells('A2:W2');
    $sheet->setCellValue('A2', 'A/C NO: ' . $dept_ac);
    $sheet->getStyle('A2')->getAlignment()->applyFromArray($centerAlign);

    $sheet->mergeCells('A3:W3');
    $sheet->setCellValue('A3', 'Salary Records for ' . ($month ?: 'All Months'));
    $sheet->getStyle('A3')->getAlignment()->applyFromArray($centerAlign);

    // Column headers
    $headers = [
    "Sr.No.", "Employee", "Designation", "Account Number", "Bank Name", "IFSC", "Month",
    "Basic", "AGP", "DA", "HRA", "Medical", "T.A.", "Other", "Gross",
    "PF", "Pro. Tax", "TDS", "Another", 
    "CL Days",         // NEW
    "LWP (₹)", "Total Deduction", "Net Salary", "LWP Days"
];
    $sheet->fromArray($headers, null, "A5");
    $sheet->getStyle("A5:W5")->getFont()->setBold(true);
    $sheet->getStyle("A5:W5")->getAlignment()->applyFromArray($centerAlign);
    $sheet->getStyle("A5:W5")->applyFromArray($borderStyle);

    // Data sources
    $salary_sources = [
        ["salary_records", "employees"],
        ["relieved_salary_records", "relieved_employees"]
    ];

    $rowNum = 6;
    $sr = 1;
   $totals = array_fill_keys([
    'gross','pf','pt','tds','another','cl','lwp','lwp_days','deduction','net'
], 0);

    foreach ($salary_sources as list($salary_table, $emp_table)) {
        $sql = "
            SELECT s.*, e.name, e.designation, e.account_number, e.basic_salary,
                   e.agp, e.da, e.hra, e.med_allow, e.ta, e.other_allow, e.gross_salary,
                   e.bank_name, e.ifsc
            FROM {$salary_table} s
            JOIN {$emp_table} e ON s.employee_id = e.id
            WHERE e.department_id = {$dept['id']}
        ";
        if ($search) {
            $sql .= " AND e.name LIKE '%" . $conn->real_escape_string($search) . "%'";
        }
        if ($month) {
            $sql .= " AND s.month = '" . $conn->real_escape_string($month) . "'";
        }

        $records = $conn->query($sql);
        while ($r = $records->fetch_assoc()) {
            $basic = round($r['basic_salary'] ?? 0);
            $agp   = round($r['agp'] ?? 0);
            $da    = round($r['da'] ?? 0);
            $hra   = round($r['hra'] ?? 0);
            $med   = round($r['med_allow'] ?? 0);
            $ta    = round($r['ta'] ?? 0);
            $other = round($r['other_allow'] ?? 0);
            $gross = round($r['gross_salary'] ?? 0);
            $pf    = round($r['pf'] ?? 0);
            $pt    = round($r['professional_tax'] ?? 0);
            $tds   = round($r['tds'] ?? 0);
            $another       = round($r['another'] ?? 0);
            $lwp_days      = floatval($r['lwp'] ?? 0);
            $lwp_deduction = round(($gross / 30) * $lwp_days);
            $cl_days = floatval($r['cl'] ?? 0); // NEW

            // Pro. Tax waiver logic
            $net_before_pt = round($r['calculated_salary'] ?? 0);
            $pt_final = ($net_before_pt - $pt) < 12000 ? 0 : $pt;

            $total_deduction = $pf + $pt_final + $tds + $another + $lwp_deduction;
            $net_salary = $gross - $total_deduction;

            // Write data row
            $sheet->fromArray([
    $sr++,
    $r['name'],
    $r['designation'],
    $r['account_number'],
    $r['bank_name'],
    $r['ifsc'],
    $r['month'],
    $basic, $agp, $da, $hra, $med, $ta, $other, $gross,
    $pf, $pt_final, $tds, $another, 
    $cl_days,          // NEW
    $lwp_deduction,
    $total_deduction, $net_salary, $lwp_days
], null, "A{$rowNum}");

            $sheet->getStyle("A{$rowNum}:W{$rowNum}")->applyFromArray($borderStyle);
            $sheet->getStyle("T{$rowNum}")->getFont()->setBold(true);
            $sheet->getRowDimension($rowNum)->setRowHeight(25);

            // Sum totals
            $totals['gross']     += $gross;
            $totals['pf']        += $pf;
            $totals['pt']        += $pt_final;
            $totals['tds']       += $tds;
            $totals['another']   += $another;
            $totals['lwp']       += $lwp_deduction;
            $totals['lwp_days']  += $lwp_days;
            $totals['deduction'] += $total_deduction;
            $totals['net']       += $net_salary;
            $totals['cl'] += $cl_days; // NEW

            $rowNum++;
        }
    }

    // Totals row
    $sheet->fromArray([
    '', 'Total Salary Amount', '', '', '', '', '', 'TOTAL:', '',
    '', '', '', '', '', $totals['gross'],
    $totals['pf'], $totals['pt'], $totals['tds'], $totals['another'],
    $totals['cl'],              // NEW
    round($totals['lwp']), 
    round($totals['deduction']),
    $totals['net'], 
    $totals['lwp_days']
], null, "A{$rowNum}");
    $sheet->getStyle("A{$rowNum}:W{$rowNum}")->getFont()->setBold(true);
    $sheet->getStyle("A{$rowNum}:W{$rowNum}")->applyFromArray($borderStyle);
    $sheet->getStyle("A{$rowNum}:W{$rowNum}")->applyFromArray($centerAlign);

    // Signature lines
    $rowNum += 3;
    $sheet->setCellValue("A{$rowNum}", "Prepared By / Signature");
    $sheet->setCellValue("W{$rowNum}", "Verified By / Authorised Signatory");
    $sheet->getStyle("A{$rowNum}")->getFont()->setBold(true);
    $sheet->getStyle("W{$rowNum}")->getFont()->setBold(true);

    // Auto-size columns
    foreach (range('A','W') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Hide unwanted columns (keep D visible, hide E and F for Bank Name and IFSC)
    $hiddenCols = ['C', 'E', 'F', 'G','H','I','J','K','L','Q','R'];
    foreach ($hiddenCols as $col) {
        $sheet->getColumnDimension($col)->setVisible(false);
    }

    $sheetIndex++;
}

// Finalize & output
$spreadsheet->setActiveSheetIndex(0);
if ($spreadsheet->getSheetCount() > 1) {
    $spreadsheet->removeSheetByIndex($spreadsheet->getSheetCount() - 1);
}

ob_clean();
flush();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="department_salary_export.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
