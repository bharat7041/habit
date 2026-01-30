<?php
// fill_template_fee_receipt.php
// Usage: Put Book1.xlsx in same folder. Adjust $placeholders or $cellMap and run.
// Requires phpoffice/phpspreadsheet (composer require phpoffice/phpspreadsheet).

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$templateFile = __DIR__ . '/Book1.xlsx'; // your uploaded template (do not overwrite original)
if (!file_exists($templateFile)) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "Template file Book1.xlsx not found in script directory.\n";
    exit;
}

// --- Sample dynamic values (replace with your real values or fetch from GET/POST) ---
$values = [
    'DATE' => '03-07-2025',
    'EDU_YEAR' => '2025-26',
    'STD_DIV' => 'COMPUTER-7 A',
    'NAME' => 'PATIL BHUMIKA VIJAY',
    'RECEIPT_NO' => '183',
    'FEE_RECEIVED_TEXT' => 'ODD Sem',
    'GR_NO' => '230943107042',
    'FEE_DESCRIPTION' => 'TUITION FEES',
    'AMOUNT' => 37800,
    'IN_WORDS' => 'Rupees Thirty Seven Thousand Eight Hundred Only',
    'PAYMENT_BY' => 'Cash'
];
// If you'd like to accept values from GET/POST, uncomment lines like below:
// $values['NAME'] = $_GET['name'] ?? $values['NAME'];

// -------------------------------
// Two replacement approaches:
// 1) Placeholder replacement: put placeholders like {{DATE}}, {{NAME}}, {{AMOUNT}} in your template cells.
//    The script will scan all cells and replace occurrences of these tokens with values.
// 2) Direct cell mapping: specify exact cell coordinates to set values (preserves formatting).
//    Useful if you know exact coordinates in the template (e.g. D7, D8, D9...).
// -------------------------------

// Example placeholder map (token => value). Template cells should contain these tokens e.g. {{NAME}}
$placeholders = [
    '{{DATE}}' => $values['DATE'],
    '{{EDU_YEAR}}' => $values['EDU_YEAR'],
    '{{STD_DIV}}' => $values['STD_DIV'],
    '{{NAME}}' => $values['NAME'],
    '{{RECEIPT_NO}}' => $values['RECEIPT_NO'],
    '{{FEE_RECEIVED_TEXT}}' => $values['FEE_RECEIVED_TEXT'],
    '{{GR_NO}}' => $values['GR_NO'],
    '{{FEE_DESCRIPTION}}' => $values['FEE_DESCRIPTION'],
    '{{AMOUNT}}' => $values['AMOUNT'],
    '{{IN_WORDS}}' => $values['IN_WORDS'],
    '{{PAYMENT_BY}}' => $values['PAYMENT_BY']
];

// Example direct cell map — uncomment and adjust coordinates to match your template.
// The script will set these cells preserving all formatting and borders in the template.
//$cellMap = [
//    'D7' => $values['DATE'],
//    'D8' => $values['EDU_YEAR'],
//    'D9' => $values['STD_DIV'],
//    'D10' => $values['NAME'],
//    'O7' => $values['RECEIPT_NO'],
//    'O8' => $values['FEE_RECEIVED_TEXT'],
//    'O9' => $values['GR_NO'],
//    'P13' => $values['AMOUNT'],           // adjust according to your template cell for amount
//    'P15' => $values['AMOUNT'],           // total cell
//    'C16' => $values['IN_WORDS'],         // in words merged cell
//    'P17' => $values['PAYMENT_BY']        // payment by cell
//];

// If you prefer direct cell mapping, set this true and ensure $cellMap is populated.
$useDirectCellMap = false;

// Optionally provide a logo to insert/replace (path) and coordinates
$logoPath = __DIR__ . '/media/vieat.png';  // change if different
$logoCoordinates = 'C1';   // where to place logo (top-left anchor)
$logoHeightPx = 80;        // pixel height (adjust)

// -----------------------------------------------------------------------------
// Load template (preserves all formatting, borders etc.)
$reader = IOFactory::createReaderForFile($templateFile);
$spreadsheet = $reader->load($templateFile);

// We'll operate on the first sheet (change index if needed)
$sheet = $spreadsheet->getActiveSheet();

// 1) If using direct cell map, write those first (preserves cell formatting)
if ($useDirectCellMap && !empty($cellMap)) {
    foreach ($cellMap as $coord => $val) {
        // simple number detection: if numeric, set as number; else string
        if (is_numeric($val)) {
            $sheet->setCellValueExplicit($coord, $val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
        } else {
            $sheet->setCellValue($coord, $val);
        }
    }
}

// 2) Placeholder replacement: search all string cells and replace tokens
if (!empty($placeholders)) {
    // iterate all cells with values
    foreach ($sheet->getRowIterator() as $row) {
        $cellIter = $row->getCellIterator();
        $cellIter->setIterateOnlyExistingCells(false); // include empty cells if needed
        foreach ($cellIter as $cell) {
            $v = $cell->getValue();
            if (!is_string($v)) continue; // only replace inside strings
            $new = $v;
            $replaced = false;
            foreach ($placeholders as $token => $rep) {
                if (strpos($new, $token) !== false) {
                    $new = str_replace($token, $rep, $new);
                    $replaced = true;
                }
            }
            if ($replaced) {
                $cell->setValueExplicit($new, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
        }
    }
}

// 3) Optionally insert logo (this places new image on top-left coordinate but keeps underlying template intact)
if ($logoPath && file_exists($logoPath)) {
    $drawing = new Drawing();
    $drawing->setPath($logoPath);
    $drawing->setCoordinates($logoCoordinates);
    $drawing->setHeight($logoHeightPx);
    // small offsets to match screenshot spacing
    $drawing->setOffsetX(5);
    $drawing->setOffsetY(5);
    $drawing->setWorksheet($sheet);
}

// 4) If you'd like to auto-format numeric AMOUNT cells to number format while preserving style,
//    you can explicitly set number format for coordinates you know contain amounts.
// Example (uncomment and adjust coordinates if needed):
// $amountCoords = ['P13','P15'];
// $numberFormatCode = '#,##0';
// foreach ($amountCoords as $c) {
//     $sheet->getStyle($c)->getNumberFormat()->setFormatCode($numberFormatCode);
// }

// -----------------------------------------------------------------------------
// Output: send file to browser (download)
$filename = 'fee_receipt_filled.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'. $filename .'"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
