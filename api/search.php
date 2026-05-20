<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

$suburb = isset($_GET['suburb']) ? trim($_GET['suburb']) : '';
$zipcode = isset($_GET['zipcode']) ? trim($_GET['zipcode']) : '';
$country = isset($_GET['country']) ? trim($_GET['country']) : 'Both';

if (empty($suburb) && empty($zipcode)) {
    echo json_encode(['success' => false, 'found' => false, 'error' => 'No search criteria']);
    exit;
}

try {
    $pdo = getPDO();
    
    $sql = "SELECT id, zip_code, zip_code_b, new_zone, toll_zip_code, suburb_state, country 
            FROM zone_list 
            WHERE 1=1";
    $params = [];
    
    if (!empty($suburb)) {
        $sql .= " AND (suburb_state LIKE :suburb OR suburb_state LIKE :suburb2)";
        $params[':suburb'] = "%$suburb%";
        $params[':suburb2'] = "%$suburb%";
    }
    
    if (!empty($zipcode)) {
        $sql .= " AND (zip_code LIKE :zip OR zip_code_b LIKE :zip)";
        $params[':zip'] = "%$zipcode%";
    }
    
    if ($country !== 'Both') {
        $sql .= " AND country = :country";
        $params[':country'] = $country;
    }
    
    $sql .= " LIMIT 100";
    
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($locations)) {
        echo json_encode(['success' => true, 'found' => false, 'message' => 'No results found']);
        exit;
    }
    
    // Fix: Ensure each location has required fields
    foreach ($locations as &$loc) {
        if (!isset($loc['country']) || empty($loc['country'])) {
            $loc['country'] = 'Australia';
        }
        if (!isset($loc['suburb_state']) || empty($loc['suburb_state'])) {
            $loc['suburb_state'] = $loc['suburb'] ?? 'Unknown';
        }
    }
    
    $primary_zone = $locations[0]['new_zone'];
    
    // Pricing table check
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS pricing (
            id INT AUTO_INCREMENT PRIMARY KEY,
            zone_name VARCHAR(20),
            weight_kg DECIMAL(10,2),
            price_aud DECIMAL(10,2)
        )");
        
        // Check if pricing exists for this zone
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM pricing WHERE zone_name = ?");
        $checkStmt->execute([$primary_zone]);
        
        if ($checkStmt->fetchColumn() == 0) {
            // Insert default pricing
            $defaultRates = [
                'ZONE 1' => [1=>20,2=>26,3=>32,4=>38,5=>44,10=>65,15=>85,20=>105],
                'ZONE 2' => [1=>25,2=>32,3=>39,4=>46,5=>53,10=>80,15=>105,20=>130],
                'ZONE 3' => [1=>35,2=>45,3=>55,4=>65,5=>75,10=>110,15=>145,20=>180]
            ];
            $insertStmt = $pdo->prepare("INSERT INTO pricing (zone_name, weight_kg, price_aud) VALUES (?, ?, ?)");
            foreach ($defaultRates as $zone => $rates) {
                foreach ($rates as $weight => $price) {
                    $insertStmt->execute([$zone, $weight, $price]);
                }
            }
        }
        
        $priceStmt = $pdo->prepare("SELECT weight_kg, price_aud FROM pricing WHERE zone_name = ? ORDER BY CAST(weight_kg AS DECIMAL) ASC");
        $priceStmt->execute([$primary_zone]);
        $rates = $priceStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $pricing = [['zone_name' => $primary_zone, 'rates' => $rates]];
        
    } catch(Exception $e) {
        $pricing = [];
    }
    
    echo json_encode([
        'success' => true,
        'found' => true,
        'count' => count($locations),
        'primary_zone' => $primary_zone,
        'locations' => $locations,
        'pricing' => $pricing
    ]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'found' => false, 'error' => $e->getMessage()]);
}
?>