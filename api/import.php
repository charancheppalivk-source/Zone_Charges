<?php
error_reporting(0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

@ini_set('max_execution_time', 300);
@ini_set('memory_limit', '256M');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJSON(['success' => false, 'error' => 'POST method required']);
}

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    sendJSON(['success' => false, 'error' => 'File upload failed']);
}

$file = $_FILES['excel_file'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($ext, ['csv', 'xlsx', 'xls'])) {
    sendJSON(['success' => false, 'error' => 'Please upload .csv, .xlsx, or .xls file']);
}

$pdo = getPDO();

// Add country column if not exists
try {
    $pdo->exec("ALTER TABLE zone_list ADD COLUMN IF NOT EXISTS country VARCHAR(50) DEFAULT 'Australia'");
} catch(Exception $e) {
    // Column might already exist
}

$replace = isset($_POST['replace']) && $_POST['replace'] === '1';
if ($replace) {
    $pdo->exec("TRUNCATE TABLE zone_list");
}

// Parse CSV file
$rows = [];
if (($handle = fopen($file['tmp_name'], 'r')) !== false) {
    // Remove BOM if present
    $bom = fread($handle, 3);
    if ($bom !== "\xEF\xBB\xBF") rewind($handle);
    
    while (($row = fgetcsv($handle, 0, ',')) !== false) {
        // Clean each cell
        $cleanRow = array_map(function($cell) {
            return trim($cell, " \t\n\r\0\x0B\"'");
        }, $row);
        $rows[] = $cleanRow;
    }
    fclose($handle);
} else {
    sendJSON(['success' => false, 'error' => 'Cannot open file']);
}

if (empty($rows)) {
    sendJSON(['success' => false, 'error' => 'File is empty']);
}

// Detect file format from first row
$firstRow = $rows[0];
$firstRowUpper = array_map('strtoupper', $firstRow);

$isNZ = false;
$isAU = false;

foreach ($firstRowUpper as $cell) {
    if ($cell === 'TOWN') $isNZ = true;
    if ($cell === 'POSTCODE') $isNZ = true;
    if ($cell === 'ZIP CODE') $isAU = true;
    if ($cell === 'NEW ZONE') $isAU = true;
}

// Determine start row (skip header if present)
$startRow = 0;
if (strpos($firstRowUpper[0] ?? '', 'ZIP') !== false || 
    strpos($firstRowUpper[0] ?? '', 'TOWN') !== false ||
    strpos($firstRowUpper[0] ?? '', 'POSTCODE') !== false ||
    strpos($firstRowUpper[0] ?? '', 'POST') !== false) {
    $startRow = 1;
}

$imported = 0;
$skipped = 0;
$errors = [];

$stmt = $pdo->prepare("INSERT INTO zone_list (country, zip_code, zip_code_b, new_zone, toll_zip_code, suburb_state) VALUES (?, ?, ?, ?, ?, ?)");

if ($isNZ) {
    // ========== NEW ZEALAND FORMAT ==========
    // Expected columns: Town, POSTCODE, Zone
    for ($i = $startRow; $i < count($rows); $i++) {
        $row = $rows[$i];
        
        $town = trim($row[0] ?? '');
        $postcode = trim($row[1] ?? '');
        $zoneRaw = strtoupper(trim($row[2] ?? ''));
        
        if (empty($postcode)) {
            $skipped++;
            continue;
        }
        
        // Extract zone number from "NEW ZEALAND (AKL)" or "ZONE 1", "ZONE 2", etc.
        $zoneVal = 'ZONE 2'; // default
        if (preg_match('/ZONE\s*(\d+)/i', $zoneRaw, $matches)) {
            $zoneVal = "ZONE " . $matches[1];
        } elseif (strpos($zoneRaw, 'AKL') !== false) {
            $zoneVal = 'ZONE 1';
        } elseif (strpos($zoneRaw, 'WEL') !== false || strpos($zoneRaw, 'CHC') !== false) {
            $zoneVal = 'ZONE 1';
        } elseif (strpos($zoneRaw, 'ZONE') !== false) {
            if (strpos($zoneRaw, '1') !== false) $zoneVal = 'ZONE 1';
            elseif (strpos($zoneRaw, '2') !== false) $zoneVal = 'ZONE 2';
            elseif (strpos($zoneRaw, '3') !== false) $zoneVal = 'ZONE 3';
        }
        
        $suburbState = $town ? $town . ' / New Zealand' : 'New Zealand';
        
        try {
            $stmt->execute([
                'New Zealand',
                $postcode,
                $postcode,
                $zoneVal,
                'Standard',
                $suburbState
            ]);
            $imported++;
        } catch(Exception $e) {
            $skipped++;
            $errors[] = $e->getMessage();
        }
    }
} else {
    // ========== AUSTRALIA FORMAT ==========
    // Expected columns: ZIP CODE, ZIP CODE, NEW ZONE, Toll ZIP CODE, SUB URBAN AREA / STATE
    for ($i = $startRow; $i < count($rows); $i++) {
        $row = $rows[$i];
        
        $zip_a = trim($row[0] ?? '');
        $zip_b = trim($row[1] ?? '');
        $zoneRaw = strtoupper(trim($row[2] ?? ''));
        $toll = trim($row[3] ?? '');
        $suburb = trim($row[4] ?? '');
        
        if (empty($zip_a) && empty($suburb)) {
            $skipped++;
            continue;
        }
        
        // Extract zone number
        $zoneVal = 'ZONE 2';
        if (preg_match('/(\d+)/', $zoneRaw, $matches)) {
            $digit = $matches[1];
            if ($digit == 1) $zoneVal = 'ZONE 1';
            elseif ($digit == 2) $zoneVal = 'ZONE 2';
            elseif ($digit == 3) $zoneVal = 'ZONE 3';
        } elseif (strpos($zoneRaw, 'ZONE 1') !== false) {
            $zoneVal = 'ZONE 1';
        } elseif (strpos($zoneRaw, 'ZONE 2') !== false) {
            $zoneVal = 'ZONE 2';
        } elseif (strpos($zoneRaw, 'ZONE 3') !== false) {
            $zoneVal = 'ZONE 3';
        }
        
        try {
            $stmt->execute([
                'Australia',
                $zip_a ?: null,
                $zip_b ?: $zip_a,
                $zoneVal,
                $toll ?: 'Standard',
                $suburb ?: null
            ]);
            $imported++;
        } catch(Exception $e) {
            $skipped++;
            $errors[] = $e->getMessage();
        }
    }
}

// Log the import
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS import_log (
        id INT AUTO_INCREMENT PRIMARY KEY,
        filename VARCHAR(255),
        imported_rows INT DEFAULT 0,
        skipped_rows INT DEFAULT 0,
        status VARCHAR(20),
        imported_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $status = ($skipped === 0) ? 'success' : ($imported > 0 ? 'partial' : 'failed');
    $logStmt = $pdo->prepare("INSERT INTO import_log (filename, imported_rows, skipped_rows, status) VALUES (?, ?, ?, ?)");
    $logStmt->execute([$file['name'], $imported, $skipped, $status]);
} catch(Exception $e) {
    // Log table error - non fatal
}

sendJSON([
    'success' => true,
    'message' => "Successfully imported $imported records",
    'total_rows' => count($rows) - $startRow,
    'imported_rows' => $imported,
    'skipped_rows' => $skipped,
    'format' => $isNZ ? 'New Zealand' : 'Australia',
    'errors' => array_slice($errors, 0, 5)
]);
?><?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

// Function to send JSON response
function sendResponse($success, $data = []) {
    $response = array_merge(['success' => $success], $data);
    echo json_encode($response);
    exit;
}

// Check if file was uploaded
if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    $errorMsg = 'No file uploaded';
    if (isset($_FILES['excel_file'])) {
        switch ($_FILES['excel_file']['error']) {
            case UPLOAD_ERR_INI_SIZE:
                $errorMsg = 'File too large (max ' . ini_get('upload_max_filesize') . ')';
                break;
            case UPLOAD_ERR_PARTIAL:
                $errorMsg = 'File only partially uploaded';
                break;
            default:
                $errorMsg = 'Upload error code: ' . $_FILES['excel_file']['error'];
        }
    }
    sendResponse(false, ['error' => $errorMsg]);
}

$replaceData = isset($_POST['replace']) && $_POST['replace'] === '1';
$fileTmpPath = $_FILES['excel_file']['tmp_name'];
$fileName = $_FILES['excel_file']['name'];

try {
    // Read the CSV file
    if (!file_exists($fileTmpPath)) {
        throw new Exception('Temporary file not found');
    }
    
    $handle = fopen($fileTmpPath, 'r');
    if ($handle === false) {
        throw new Exception('Cannot open uploaded file');
    }
    
    // Detect delimiter
    $firstLine = fgets($handle);
    rewind($handle);
    
    $delimiter = ',';
    if (strpos($firstLine, ';') !== false) {
        $delimiter = ';';
    } elseif (strpos($firstLine, "\t") !== false) {
        $delimiter = "\t";
    }
    
    // Read headers
    $headers = fgetcsv($handle, 0, $delimiter);
    if (!$headers) {
        fclose($handle);
        throw new Exception('CSV file is empty or invalid');
    }
    
    // Clean headers
    $headers = array_map(function($header) {
        return trim(strtolower(preg_replace('/[^a-z]/i', '', $header)));
    }, $headers);
    
    // Find column indexes
    $zipIndex = -1;
    $suburbIndex = -1;
    $zoneIndex = -1;
    $tollIndex = -1;
    $countryIndex = -1;
    
    foreach ($headers as $index => $header) {
        if (strpos($header, 'zip') !== false || strpos($header, 'postcode') !== false) {
            $zipIndex = $index;
        }
        if (strpos($header, 'suburb') !== false || strpos($header, 'town') !== false || strpos($header, 'city') !== false) {
            $suburbIndex = $index;
        }
        if (strpos($header, 'zone') !== false) {
            $zoneIndex = $index;
        }
        if (strpos($header, 'toll') !== false || strpos($header, 'metro') !== false) {
            $tollIndex = $index;
        }
        if (strpos($header, 'country') !== false) {
            $countryIndex = $index;
        }
    }
    
    // Auto-detect if not found (assume first two columns are ZIP and Suburb)
    if ($zipIndex === -1 && $suburbIndex === -1) {
        if (count($headers) >= 2) {
            $zipIndex = 0;
            $suburbIndex = 1;
        }
    }
    
    if ($zipIndex === -1 && $suburbIndex === -1) {
        fclose($handle);
        throw new Exception('Could not find ZIP/Postcode or Suburb columns. Headers found: ' . implode(', ', $headers));
    }
    
    // Read data
    $data = [];
    $rowNumber = 1;
    while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
        $rowNumber++;
        
        // Skip empty rows
        if (empty(array_filter($row))) {
            continue;
        }
        
        $record = [];
        
        // Get ZIP code
        if ($zipIndex !== -1 && isset($row[$zipIndex])) {
            $zipValue = trim($row[$zipIndex]);
            $zipValue = preg_replace('/[^0-9]/', '', $zipValue);
            $record['zip_code'] = !empty($zipValue) ? $zipValue : null;
        }
        
        // Get Suburb
        if ($suburbIndex !== -1 && isset($row[$suburbIndex])) {
            $record['suburb_state'] = !empty($row[$suburbIndex]) ? trim($row[$suburbIndex]) : null;
        }
        
        // Get Zone
        if ($zoneIndex !== -1 && isset($row[$zoneIndex])) {
            $zoneValue = strtoupper(trim($row[$zoneIndex]));
            if (strpos($zoneValue, '1') !== false || strpos($zoneValue, 'METRO') !== false) {
                $record['new_zone'] = 'ZONE 1';
            } elseif (strpos($zoneValue, '2') !== false || strpos($zoneValue, 'NON METRO') !== false) {
                $record['new_zone'] = 'ZONE 2';
            } elseif (strpos($zoneValue, '3') !== false || strpos($zoneValue, 'REMOTE') !== false) {
                $record['new_zone'] = 'ZONE 3';
            } else {
                $record['new_zone'] = !empty($zoneValue) ? $zoneValue : 'ZONE 2';
            }
        } else {
            $record['new_zone'] = 'ZONE 2';
        }
        
        // Get Toll
        if ($tollIndex !== -1 && isset($row[$tollIndex])) {
            $record['toll_zip_code'] = !empty($row[$tollIndex]) ? trim($row[$tollIndex]) : null;
        }
        
        // Get Country
        if ($countryIndex !== -1 && isset($row[$countryIndex])) {
            $countryValue = trim($row[$countryIndex]);
            $record['country'] = !empty($countryValue) ? $countryValue : 'Australia';
        } else {
            $record['country'] = 'Australia';
        }
        
        // Skip if no useful data
        if (empty($record['zip_code']) && empty($record['suburb_state'])) {
            continue;
        }
        
        $data[] = $record;
    }
    fclose($handle);
    
    if (empty($data)) {
        throw new Exception('No valid data rows found in file');
    }
    
    // Connect to database and import
    $pdo = getPDO();
    $pdo->beginTransaction();
    
    if ($replaceData) {
        $pdo->exec("TRUNCATE TABLE zone_list");
    }
    
    $totalRows = count($data);
    $importedRows = 0;
    $skippedRows = 0;
    
    $insertSql = "INSERT INTO zone_list (zip_code, zip_code_b, new_zone, toll_zip_code, suburb_state, country, imported_at) 
                  VALUES (:zip_code, NULL, :new_zone, :toll_zip_code, :suburb_state, :country, NOW())";
    $stmt = $pdo->prepare($insertSql);
    
    foreach ($data as $row) {
        try {
            $stmt->execute([
                ':zip_code' => $row['zip_code'] ?? null,
                ':new_zone' => $row['new_zone'] ?? 'ZONE 2',
                ':toll_zip_code' => $row['toll_zip_code'] ?? null,
                ':suburb_state' => $row['suburb_state'] ?? null,
                ':country' => $row['country'] ?? 'Australia'
            ]);
            $importedRows++;
        } catch (PDOException $e) {
            $skippedRows++;
            error_log("Import error: " . $e->getMessage() . " for data: " . json_encode($row));
        }
    }
    
    // Determine status
    $status = 'success';
    $message = "Successfully imported $importedRows records";
    
    if ($importedRows === 0 && $totalRows > 0) {
        $status = 'failed';
        $message = "Import failed: No records could be imported";
    } elseif ($importedRows < $totalRows && $importedRows > 0) {
        $status = 'partial';
        $message = "Partial import: $importedRows of $totalRows records imported. $skippedRows rows skipped.";
    }
    
    // Log the import
    try {
        $logSql = "INSERT INTO import_log (filename, total_rows, imported_rows, skipped_rows, status, message, imported_at) 
                   VALUES (:filename, :total_rows, :imported_rows, :skipped_rows, :status, :message, NOW())";
        $logStmt = $pdo->prepare($logSql);
        $logStmt->execute([
            ':filename' => $fileName,
            ':total_rows' => $totalRows,
            ':imported_rows' => $importedRows,
            ':skipped_rows' => $skippedRows,
            ':status' => $status,
            ':message' => $message
        ]);
    } catch (Exception $e) {
        // Log error but continue
        error_log("Failed to log import: " . $e->getMessage());
    }
    
    $pdo->commit();
    
    sendResponse(true, [
        'message' => $message,
        'total_rows' => $totalRows,
        'imported_rows' => $importedRows,
        'skipped_rows' => $skippedRows,
        'format' => 'csv'
    ]);
    
} catch (Exception $e) {
    if (isset($pdo)) {
        try { $pdo->rollBack(); } catch(Exception $e) {}
    }
    
    // Log failed import
    try {
        $pdo = getPDO();
        $logSql = "INSERT INTO import_log (filename, total_rows, imported_rows, skipped_rows, status, message, imported_at) 
                   VALUES (:filename, 0, 0, 0, 'failed', :message, NOW())";
        $logStmt = $pdo->prepare($logSql);
        $logStmt->execute([
            ':filename' => $fileName,
            ':message' => $e->getMessage()
        ]);
    } catch(Exception $logError) {
        // Ignore
    }
    
    sendResponse(false, ['error' => $e->getMessage()]);
}
?>