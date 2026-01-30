<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Load template sheet
$templatePath = __DIR__ . '/Book1.xlsx';
$template = IOFactory::load($templatePath);
$tplSheet = $template->getSheet(0);

// Load student list
$inputPath = __DIR__ . '/3rd SEM D2D_MYSY_List.xlsx';
$input = IOFactory::load($inputPath);
$dataSheet = $input->getActiveSheet();
$rows = $dataSheet->toArray(null, true, true, true);

// Output workbook
$output = new Spreadsheet();
$output->removeSheetByIndex(0); // remove default blank

// Logo path (optional)
$logoPath = __DIR__ . '/media/vieat.png';

$recordsProcessed = 0;

foreach ($rows as $index => $row) {
    if ($index === 1) continue; // skip header row

    // Expected column structure (adjust if needed)
    $gr_no = trim($row['A'] ?? '');
    $name = trim($row['B'] ?? '');
    $date = trim($row['C'] ?? '');
    $receipt_no = trim($row['D'] ?? '');
    $std_div = trim($row['E'] ?? '');

    if (!$gr_no || !$name || !$receipt_no) continue;

    // Clone and rename sheet
    $cloned = clone $tplSheet;
    $sheetTitle = substr(preg_replace('/[^A-Za-z0-9]/', '_', $name), 0, 25) . '_' . ($recordsProcessed + 1);
    $cloned->setTitle($sheetTitle);
    $output->addSheet($cloned);

    // Fill in values (adjust cells if needed)
    $cloned->setCellValue('D7', $date);           // Date
    $cloned->setCellValue('D9', $std_div);        // Std/Div
    $cloned->setCellValue('D11', $name);          // Name
    $cloned->setCellValue('K7', $receipt_no);     // Receipt No
    $cloned->setCellValue('K9', 'ODD Sem');       // Fee Received
    $cloned->setCellValue('K11', $gr_no);         // GR No
    $cloned->setCellValue('P13', 37800);          // Amount
    $cloned->setCellValue('P14', 37800);          // Total
    $cloned->setCellValue('D15', 'Rupees Thirty Seven Thousand Eight Hundred Only');
    $cloned->setCellValue('D17', 'Cash');

    // Add logo (optional)
    if (file_exists($logoPath)) {
        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
        $drawing->setName('Logo');
        $drawing->setPath($logoPath);
        $drawing->setCoordinates('B2');
        $drawing->setHeight(120);
        $drawing->setWorksheet($cloned);
    }

    $recordsProcessed++;
}

// Set active to first sheet
$output->setActiveSheetIndex(0);

// Output file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="receipts_generated.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($output, 'Xlsx');
$writer->save('php://output');
exit;
