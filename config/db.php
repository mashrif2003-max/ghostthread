<?php

$host = "localhost";
$user = "root";
$password = "";   // must be empty in XAMPP
$dbname = "ghostthread";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>