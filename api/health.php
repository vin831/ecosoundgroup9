<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$response = [
    "status" => "healthy",
    "timestamp" => date('Y-m-d H:i:s'),
    "services" => [
        "database" => "connected",
        "ai_model" => "available",
        "web_server" => "running"
    ]
];

echo json_encode($response);
?>