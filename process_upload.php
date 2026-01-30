<?php
// process_upload.php
// Bulk receipt generator with XML-level token replacement (handles textboxes/shapes too)
// Requirements: phpoffice/phpspreadsheet (composer) and ZipArchive enabled.

set_time_limit(600);
ini_set('memory_limit', '1024M');
error_reporting(E_ALL);
ini_set('display_errors', 0);

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

// ------------------ Config ------------------
$templateFile = __DIR__ . '/Book1.xlsx';     // template
$logoPath     = __DIR__ . '/media/vieat.png';// optional logo (set to null or '' to skip)
$logoCoords   = 'C1';
$logoHeightPx = 80;

$maxRows      = 2000;    // safety limit: maximum data rows allowed in upload
// --------------------------------------------

// helper: cleanup recursive
function rrmdir($dir) {
    if (!is_dir($dir)) return;
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $item) {
        if ($item->isDir()) rmdir($item->getRealPath());
        else unlink($item->getRealPath());
    }
    rmdir($dir);
}

// helper: XML-safe escape for replacements (we'll insert escaped strings into XML)
function xml_escape($s) {
    return htmlspecialchars((string)$s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

/**
 * replace_tokens_in_xlsx
 * Performs textual replacements across the .xlsx package XML parts.
 * - $templatePath: original xlsx (read-only)
 * - $replacements: assoc array of token => replacement (token must match template exact string e.g. '{{NAME}}')
 * - $outPath: path to write modified xlsx
 */
function replace_tokens_in_xlsx($templatePath, $replacements, $outPath) {
    if (!file_exists($templatePath)) throw new Exception("Template missing: $templatePath");
    $zip = new ZipArchive();
    if ($zip->open($templatePath) !== true) throw new Exception("Unable to open template zip");

    // prepare escaped replacements for XML insertion
    $escaped = [];
    foreach ($replacements as $token => $val) {
        // ensure token is string and preserve exact token key
        $t = (string)$token;
        $escaped[$t] = xml_escape($val);
    }

    // prepare temporary zip
    $tmpZip = $outPath . '.tmp';
    $out = new ZipArchive();
    if ($out->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        $zip->close();
        throw new Exception("Unable to create temporary zip");
    }

    // iterate entries
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $stat = $zip->statIndex($i);
        $name = $stat['name'];
        $content = $zip->getFromIndex($i);
        if ($content === false) $content = '';

        // attempt replacements only in text-like files
        if (preg_match('/\.(xml|rels|vml|txt|xml\.rels|drawing)/i', $name) && strpos($content, '{{') !== false) {
            $newContent = $content;
            foreach ($escaped as $token => $val) {
                if (strpos($newContent, $token) !== false) {
                    $newContent = str_replace($token, $val, $newContent);
                }
            }
            $out->addFromString($name, $newContent);
        } else {
            $out->addFromString($name, $content);
        }
    }

    $zip->close();
    $out->close();

    // move temp to outPath
    if (!rename($tmpZip, $outPath)) {
        // fallback copy
        if (!copy($tmpZip, $outPath)) {
            @unlink($tmpZip);
            throw new Exception("Failed to write output xlsx");
        }
        @unlink($tmpZip);
    }
    return true;
}

// ------------------ Upload validation ------------------
if (!isset($_FILES['bulkFile']) || $_FILES['bulkFile']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo "Upload failed or no file sent.";
    exit;
}
$uploaded = $_FILES['bulkFile'];
$ext = strtolower(pathinfo($uploaded['name'], PATHINFO_EXTENSION));
if ($ext !== 'xlsx') {
    http_response_code(400);
    echo "Please upload a .xlsx file (Excel workbook).";
    exit;
}

// temp working dir
$workDir = sys_get_temp_dir() . '/receipt_bulk_' . bin2hex(random_bytes(6));
if (!mkdir($workDir, 0700, true)) {
    http_response_code(500);
    echo "Failed to create temp dir.";
    exit;
}

$uploadedPath = $workDir . '/' . basename($uploaded['name']);
if (!move_uploaded_file($uploaded['tmp_name'], $uploadedPath)) {
    rrmdir($workDir);
    http_response_code(500);
    echo "Failed to move uploaded file.";
    exit;
}

// Load uploaded workbook (we expect header row at row 1)
try {
    $reader = IOFactory::createReaderForFile($uploadedPath);
    $reader->setReadDataOnly(false);
    $uploadedSpreadsheet = $reader->load($uploadedPath);
} catch (Exception $e) {
    rrmdir($workDir);
    http_response_code(500);
    echo "Failed to read uploaded workbook: " . $e->getMessage();
    exit;
}

$sheet = $uploadedSpreadsheet->getActiveSheet();
$highestColumn = $sheet->getHighestColumn();
$highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
$header = [];
for ($c = 1; $c <= $highestColumnIndex; $c++) {
    $val = $sheet->getCellByColumnAndRow($c, 1)->getValue();
    if ($val !== null) {
        $h = trim((string)$val);
        if ($h !== '') $header[$c] = $h;
    }
}
if (empty($header)) {
    rrmdir($workDir);
    http_response_code(400);
    echo "Uploaded sheet has no header row.";
    exit;
}

$highestRow = $sheet->getHighestRow();
$dataRows = $highestRow - 1;
if ($dataRows <= 0) {
    rrmdir($workDir);
    echo "No data rows found in uploaded sheet.";
    exit;
}
if ($dataRows > $maxRows) {
    rrmdir($workDir);
    http_response_code(400);
    echo "Too many rows. Max allowed: $maxRows";
    exit;
}

// ------------------ Process each row ------------------
$generated = [];
for ($r = 2; $r <= $highestRow; $r++) {
    // build row data keyed by header text
    $rowData = [];
    $emptyRow = true;
    foreach ($header as $colIdx => $colName) {
        $cell = $sheet->getCellByColumnAndRow($colIdx, $r);
        // For safety, get plain text for RichText
        $val = $cell ? $cell->getValue() : '';
        if ($val !== null && $val !== '') $emptyRow = false;
        $rowData[$colName] = $val;
    }
    if ($emptyRow) continue;

    // Build replacements array. We will create tokens like {{NAME}} from header "NAME" or accept headers already containing braces.
    $replacements = [];
    foreach ($rowData as $hdr => $val) {
        $h = trim((string)$hdr);
        if ($h === '') continue;
        // if header is like {{NAME}} or {{NAME }}, preserve token as-is trimmed
        if (preg_match('/^\{\{.*\}\}$/', $h)) {
            $token = preg_replace('/\s+/', '', $h); // remove stray spaces in token
            $token = strtoupper($token);
        } else {
            $token = '{{' . strtoupper(preg_replace('/\s+/', '', $h)) . '}}';
        }
        // store replacement (strings, numbers allowed)
        $replacements[$token] = $val;
    }

    // create a per-row modified template via XML replacement
    $tempTemplatePath = $workDir . '/template_filled_' . $r . '.xlsx';
    try {
        replace_tokens_in_xlsx($templateFile, $replacements, $tempTemplatePath);
    } catch (Exception $e) {
        // If XML-level replacement fails, try fallback: load template and do sheet-level replacements (less powerful)
        // We'll attempt a gentle fallback rather than aborting everything.
        try {
            copy($templateFile, $tempTemplatePath);
        } catch (Exception $e2) {
            rrmdir($workDir);
            http_response_code(500);
            echo "Failed to prepare template for row {$r}: " . $e->getMessage();
            exit;
        }
    }

    // Now load the temp template with PhpSpreadsheet and perform final cell-level replacements
    try {
        $templReader = IOFactory::createReaderForFile($tempTemplatePath);
        $templSpreadsheet = $templReader->load($tempTemplatePath);
    } catch (Exception $e) {
        rrmdir($workDir);
        http_response_code(500);
        echo "Failed to load modified template for row {$r}: " . $e->getMessage();
        exit;
    }

    $templSheet = $templSpreadsheet->getActiveSheet();

    // Secondary replacement loop: handle RichText cells, and numeric "exact-token" cases which XML replace may not have handled as numbers
    // Normalize replacements keys for matching (uppercase tokens)
    $normRepl = [];
    foreach ($replacements as $k => $v) {
        $normRepl[strtoupper((string)$k)] = $v;
    }

    foreach ($templSheet->getRowIterator() as $rowObj) {
        $cellIter = $rowObj->getCellIterator();
        $cellIter->setIterateOnlyExistingCells(false);
        foreach ($cellIter as $cell) {
            $orig = $cell->getValue();
            $text = '';
            if ($orig instanceof RichText) {
                $text = $orig->getPlainText();
            } elseif ($orig !== null) {
                $text = (string)$orig;
            }
            if ($text === '') continue;

            $newText = $text;
            $replaced = false;
            foreach ($normRepl as $token => $repVal) {
                if (strpos(strtoupper($newText), strtoupper($token)) !== false) {
                    // detect exact-token numeric case (cell contains only token)
                    if (trim($newText) === trim($token) && is_numeric($repVal)) {
                        $cell->setValueExplicit((float)$repVal, DataType::TYPE_NUMERIC);
                        $replaced = true;
                        break;
                    } else {
                        $newText = str_ireplace($token, (string)$repVal, $newText);
                        $replaced = true;
                    }
                }
            }
            if ($replaced) {
                // set string or numeric appropriately
                if (is_numeric($newText)) {
                    // if newText is numeric string, set numeric
                    $cell->setValueExplicit((float)$newText, DataType::TYPE_NUMERIC);
                } else {
                    $cell->setValueExplicit($newText, DataType::TYPE_STRING);
                }
            }
        }
    }

    // Also replace header/footer texts (safe)
    $hf = $templSheet->getHeaderFooter();
    $hfParts = [
        'OddHeader' => $hf->getOddHeader(),
        'OddFooter' => $hf->getOddFooter(),
        'EvenHeader'=> $hf->getEvenHeader(),
        'EvenFooter'=> $hf->getEvenFooter(),
        'FirstHeader'=> $hf->getFirstHeader(),
        'FirstFooter'=> $hf->getFirstFooter(),
    ];
    foreach ($hfParts as $method => $text) {
        if ($text && strpos($text, '{{') !== false) {
            $newText = $text;
            foreach ($normRepl as $token => $repVal) {
                if (stripos($newText, $token) !== false) {
                    $newText = str_ireplace($token, (string)$repVal, $newText);
                }
            }
            $setter = 'set' . $method;
            if (method_exists($hf, $setter)) {
                $hf->{$setter}($newText);
            }
        }
    }

    // Optional: insert logo if available
    if ($logoPath && file_exists($logoPath)) {
        try {
            $drawing = new Drawing();
            $drawing->setPath($logoPath);
            $drawing->setCoordinates($logoCoords);
            $drawing->setHeight($logoHeightPx);
            $drawing->setOffsetX(5);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($templSheet);
        } catch (Throwable $e) {
            // non-fatal: continue without logo
        }
    }

    // Save generated receipt
    $nameVal = $rowData['NAME'] ?? $rowData['{{NAME}}'] ?? 'row' . ($r-1);
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', substr((string)$nameVal, 0, 40));
    $outFile = $workDir . '/receipt_' . str_pad($r-1, 4, '0', STR_PAD_LEFT) . '_' . $safeName . '.xlsx';

    try {
        $writer = new Xlsx($templSpreadsheet);
        $writer->save($outFile);
    } catch (Exception $e) {
        rrmdir($workDir);
        http_response_code(500);
        echo "Failed to save generated receipt for row {$r}: " . $e->getMessage();
        exit;
    }

    $generated[] = $outFile;

    // free memory
    $templSpreadsheet->disconnectWorksheets();
    unset($templSpreadsheet);
    // remove per-row temp template file
    @unlink($tempTemplatePath);
}

// If nothing generated
if (empty($generated)) {
    rrmdir($workDir);
    echo "No receipts generated (check uploaded data rows).";
    exit;
}

// Create ZIP
$zipPath = $workDir . '/receipts_' . date('Ymd_His') . '.zip';
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
    rrmdir($workDir);
    http_response_code(500);
    echo "Failed to create ZIP archive.";
    exit;
}
foreach ($generated as $file) {
    $zip->addFile($file, basename($file));
}
$zip->close();

// Serve ZIP to browser
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="'.basename($zipPath).'"');
header('Content-Length: ' . filesize($zipPath));
readfile($zipPath);

// cleanup
rrmdir($workDir);
exit;
