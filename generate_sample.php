<?php
// generate_sample.php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Define the placeholder columns that your template expects.
// Make sure these match tokens used in your template (e.g. {{NAME}}).
$columns = [
    'DATE','EDU_YEAR','STD_DIV','NAME','RECEIPT_NO',
    'FEE_RECEIVED_TEXT','GR_NO','FEE_DESCRIPTION','AMOUNT','IN_WORDS','PAYMENT_BY'
];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header row
$col = 1;
foreach ($columns as $c) {
    $sheet->setCellValueByColumnAndRow($col, 1, $c);
    $col++;
}

// Add one sample data row to illustrate format
$sample = [
    '03-07-2025','2025-26','COMPUTER-7 A','PATIL BHUMIKA VIJAY','183',
    'ODD Sem','230943107042','TUITION FEES','37800','Rupees Thirty Seven Thousand Eight Hundred Only','Cash'
];
$col = 1;
foreach ($sample as $v) {
    $sheet->setCellValueByColumnAndRow($col, 2, $v);
    $col++;
}

$writer = new Xlsx($spreadsheet);

$fname = 'bulk_sample_receipts.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$fname.'"');
$writer->save('php://output');
exit;
