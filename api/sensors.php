<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Return empty array as we're using a simplified schema without sensors table
echo json_encode([]);
?>