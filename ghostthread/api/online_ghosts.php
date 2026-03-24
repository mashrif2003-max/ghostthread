<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$user_hash = md5($_SERVER['REMOTE_ADDR'] . session_id());

// update or insert current user
$stmt = $conn->prepare("
    INSERT INTO active_ghosts (user_hash, last_seen)
    VALUES (?, NOW())
    ON DUPLICATE KEY UPDATE last_seen = NOW()
");
$stmt->bind_param("s", $user_hash);
$stmt->execute();

// remove ghosts inactive for 2 minutes
$conn->query("
    DELETE FROM active_ghosts
    WHERE last_seen < (NOW() - INTERVAL 2 MINUTE)
");

// count active ghosts
$result = $conn->query("SELECT COUNT(*) AS total FROM active_ghosts");
$row = $result->fetch_assoc();

echo json_encode([
    "ghosts" => (int)$row['total']
]);