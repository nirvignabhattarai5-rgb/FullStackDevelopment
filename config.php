<?php
// Copy this file to config.php and enter your own database details.
if (PHP_SAPI === 'cli-server') {
    // Local development: start the SSH tunnel on port 3307.
    $host = '127.0.0.1;port=3307';
} else {
    // Hosted server.
    $host = 'localhost';
}

$db = 'np03cs4a250322';
$user = 'np03cs4a250322';
$pass = '7XHsjdRkMPydne';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
