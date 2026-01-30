<?php
require 'vendor/autoload.php';
include "db.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$search = $_GET['search'] ?? '';
$dept_id = $_GET['department_id'] ?? '';

$query = "SELECT e.*, d.name AS dept_name FROM employees e 
          LEFT JOIN departments d ON e.department_id = d.id WHERE 1";
if ($search) $query .= " AND e.name LIKE '%$search%'";
if ($dept_id) $query .= " AND e.department_id = $dept_id";

$res = $conn->query($query);

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set headers
$headers = ['Name', 'Designation', 'Account No.', 'Department', 'Basic', 'AGP', 'DA', 'HRA', 'Medical', 'T.A.', 'Other Allow.', 'Gross Salary', 'PF', 'Pro. Tax', 'TDS', 'Another'];
$sheet->fromArray($headers, NULL, 'A1');

// Insert data rows
$row = 2;
while ($emp = $res->fetch_assoc()) {
    $sheet->fromArray([
        $emp['name'],
        $emp['designation'],
        $emp['account_number'],
        $emp['dept_name'],
        round($emp['basic_salary']),
        round($emp['agp']),
        round($emp['da']),
        round($emp['hra']),
        round($emp['med_allow']),
        round($emp['ta']),
        round($emp['other_allow']),
        round($emp['gross_salary']),
        round($emp['pf']),
        round($emp['professional_tax']),
        round($emp['tds']),
        round($emp['another']),
    ], NULL, "A{$row}");
    $row++;
}

// Set filename and send to browser
$filename = "employee_data_filtered.xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
