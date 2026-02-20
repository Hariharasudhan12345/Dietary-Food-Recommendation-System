<?php
$host = 'localhost';
$db = 'dietary_app';
$user = 'root';
$password = 'rdbms';

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
