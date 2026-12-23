<?php
require_once __DIR__.'/includes/slots.php';
header('Cache-Control: private, no-store');
header('Content-Type: application/json; charset=utf-8');
$date = $_GET['date'] ?? '';
if (!validDay($date)) {
    http_response_code(422);
    exit('{"error":"Select a valid date."}');
}
try {
    require __DIR__.'/db.connection/db_connection.php';
    echo json_encode(availability($conn, $date), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(503);
    echo '{"error":"Times are temporarily unavailable."}';
}
