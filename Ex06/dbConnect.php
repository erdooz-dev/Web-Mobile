<?php
$dbHost = 'localhost';
$dbUser = 'em5694';
$dbPass = '233042746Em!';
$dbName = 'em5694';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    exit('Database connection failed: ' . htmlspecialchars($mysqli->connect_error));
}
$mysqli->set_charset('utf8mb4');
?>
