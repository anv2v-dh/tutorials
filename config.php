<?php
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the server
    $host = 'localhost';
}
$db   = 'np03cs4a250095'; // Your specific database
$user = 'np03cs4a250095'; // Your specific username
$pass = 'qdTFnCBdLwhgmh'; // <--- REPLACE THIS
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";