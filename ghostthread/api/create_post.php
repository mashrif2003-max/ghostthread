<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// rate limit
if (isset($_SESSION['last_post_time'])) {
    if (time() - $_SESSION['last_post_time'] < 15) {
        die("Slow down! Wait 15 seconds.");
    }
}

$content = trim($_POST['content']);
if ($content === "") exit;

// whisper checkbox
$whisper = isset($_POST['whisper']) && $_POST['whisper'] == 1 ? 1 : 0;

// generate ghost name if not exists
if (!isset($_SESSION['ghost_name'])) {
    $_SESSION['ghost_name'] = "Ghost#" . strtoupper(substr(md5(session_id()), 0, 4));
}

$ghost_name = $_SESSION['ghost_name'];

$stmt = $conn->prepare(
    "INSERT INTO posts (content, ghost_name, whisper) VALUES (?, ?, ?)"
);

$stmt->bind_param("ssi", $content, $ghost_name, $whisper);
$stmt->execute();

$_SESSION['last_post_time'] = time();
?>