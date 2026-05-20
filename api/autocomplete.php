<?php
error_reporting(E_ALL);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$country = isset($_GET['country']) ? trim($_GET['country']) : 'Both';

if (strlen($query) < 2) {
    echo json_encode(['success' => true, 'suggestions' => []]);
    exit;
}

try {
    $pdo = getPDO();
    
    $sql = "SELECT DISTINCT 
            suburb_state as suburb, 
            zip_code as zipcode, 
            new_zone,
            country 
            FROM zone_list 
            WHERE (suburb_state LIKE :query OR zip_code LIKE :query)";
    $params = [':query' => "%$query%"];
    
    if ($country !== 'Both') {
        $sql .= " AND country = :country";
        $params[':country'] = $country;
    }
    
    $sql .= " LIMIT 20";
    
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $suggestions = [];
    foreach ($results as $row) {
        $suggestions[] = [
            'suburb' => $row['suburb'] ?? '',
            'zipcode' => $row['zipcode'] ?? '',
            'new_zone' => $row['new_zone'] ?? 'ZONE 2',
            'country' => $row['country'] ?? 'Australia'
        ];
    }
    
    echo json_encode(['success' => true, 'suggestions' => $suggestions]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'suggestions' => [], 'error' => $e->getMessage()]);
}
?>