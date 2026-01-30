<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\RichText\RichText;

$templateFile = __DIR__ . '/Book1.xlsx';
if (!file_exists($templateFile)) { echo "Book1.xlsx not found\n"; exit; }

$reader = IOFactory::createReaderForFile($templateFile);
$spreadsheet = $reader->load($templateFile);

$sheet = $spreadsheet->getActiveSheet();

echo "Scanning sheet: " . $sheet->getTitle() . PHP_EOL;
$found = false;

// Scan all cells
foreach ($sheet->getRowIterator() as $row) {
    $cellIter = $row->getCellIterator();
    $cellIter->setIterateOnlyExistingCells(false);
    foreach ($cellIter as $cell) {
        $coord = $cell->getCoordinate();
        $val = $cell->getValue();
        if ($val instanceof RichText) $text = $val->getPlainText();
        else $text = (string)$val;
        if (strpos($text, '{{') !== false) {
            echo "Cell $coord contains token: \"$text\"\n";
            $found = true;
        }
    }
}

// Headers/footers
$hf = $sheet->getHeaderFooter();
$hfParts = [
    'oddHeader' => $hf->getOddHeader(),
    'oddFooter' => $hf->getOddFooter(),
    'evenHeader' => $hf->getEvenHeader(),
    'evenFooter' => $hf->getEvenFooter(),
    'firstHeader' => $hf->getFirstHeader(),
    'firstFooter' => $hf->getFirstFooter(),
];
foreach ($hfParts as $k => $v) {
    if ($v && strpos($v, '{{') !== false) {
        echo "Header/Footer ($k) contains token: \"$v\"\n";
        $found = true;
    }
}

// Drawings (shapes / textboxes)
$drawings = $sheet->getDrawingCollection();
foreach ($drawings as $i => $d) {
    // Many drawing types don't expose textbox text; try some common accessible props
    $name = method_exists($d,'getName') ? $d->getName() : 'unnamed';
    $desc = method_exists($d,'getDescription') ? $d->getDescription() : '';
    $coords = method_exists($d,'getCoordinates') ? $d->getCoordinates() : '';
    if (strpos($name, '{{') !== false) {
        echo "Drawing $i ($coords) name contains token: \"$name\"\n"; $found = true;
    }
    if ($desc && strpos($desc, '{{') !== false) {
        echo "Drawing $i ($coords) description contains token: \"$desc\"\n"; $found = true;
    }
}

if (!$found) echo "No {{ tokens found in cells, headers/footers, or drawing name/description.\n";
exit;
