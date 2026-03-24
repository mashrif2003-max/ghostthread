<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$dbname = "ghostthread";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>