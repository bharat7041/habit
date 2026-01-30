<?php
// index.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Bulk Fee Receipt Generator</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family: Arial, sans-serif;max-width:760px;margin:40px auto;padding:0 20px;}
    h1{margin-bottom:8px}
    .box{border:1px solid #ddd;padding:18px;border-radius:8px;margin-bottom:16px}
    input[type=file]{display:block;margin-top:8px}
    .hint{font-size:13px;color:#555}
    button{padding:10px 14px;border-radius:6px;border:0;background:#0b74da;color:#fff;cursor:pointer}
  </style>
</head>
<body>
  <h1>Bulk Fee Receipt Generator</h1>

  <div class="box">
    <h3>Step 1 — Download sample</h3>
    <p class="hint">Download the sample Excel to see required columns (placeholders). Fill rows and save as .xlsx.</p>
    <a href="generate_sample.php"><button type="button">Download sample XLSX</button></a>
  </div>

  <div class="box">
    <h3>Step 2 — Upload filled Excel</h3>
    <p class="hint">Upload the file you edited. Each row will generate one receipt.</p>
    <form action="process_upload.php" method="post" enctype="multipart/form-data">
      <label for="bulkFile">Choose filled .xlsx file</label>
      <input type="file" name="bulkFile" id="bulkFile" accept=".xlsx" required>
      <p class="hint">Max rows recommended: 500. File size limit depends on PHP settings.</p>
      <div style="margin-top:12px">
        <button type="submit">Generate Receipts (ZIP)</button>
      </div>
    </form>
  </div>

  <div class="box">
    <h3>Notes</h3>
    <ul class="hint">
      <li>This uses PhpSpreadsheet (composer require phpoffice/phpspreadsheet)</li>
      <li>Put your template `Book1.xlsx` and any logo (e.g. media/vieat.png) in the same folder as the scripts.</li>
      <li>By default each row becomes one filled XLSX file named like <code>receipt_001_PATIL_BHUMIKA.xlsx</code>.</li>
    </ul>
  </div>
</body>
</html>
