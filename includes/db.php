<?php
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '1234';
$DB_NAME = 'mi_tortuga';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("Fallo conexión MySQL: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>