<?php
// Database connection details
$servername = "localhost";
// Determine if the server is localhost
if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost','127.0.0.1','::1'], true)) {
    $servername = '127.0.0.1';
    $username = "root";
    $password = "";
    $dbname = "appledental";
}
else {
    $username = "appledentalspecialities";
    $password = "aR6HPpKhxuyNlGcaZucfhPqCV";
    $dbname = "appledentalspecialities";

}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($servername, $username, $password, $dbname, (int)(getenv('CLINIC_DB_PORT') ?: ini_get('mysqli.default_port')));
$conn->set_charset('utf8mb4');
