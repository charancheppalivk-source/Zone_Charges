<?php
header('Content-Type: application/json');
echo json_encode([
    'max_execution_time'  => ini_get('max_execution_time'),
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size'       => ini_get('post_max_size'),
    'memory_limit'        => ini_get('memory_limit'),
    'php_version'         => PHP_VERSION,
]);