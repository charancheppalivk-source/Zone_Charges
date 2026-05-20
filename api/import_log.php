<?php
require_once 'config.php';

$pdo = getPDO();

$count = $pdo->query("SELECT COUNT(*) as total FROM zone_list")->fetch(PDO::FETCH_ASSOC);

sendJSON([
    'success' => true,
    'total_records_in_db' => $count['total'],
    'logs' => []
]);
?>