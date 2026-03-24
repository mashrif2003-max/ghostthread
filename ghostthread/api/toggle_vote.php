<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$post_id = (int)$_POST['post_id'];
$vote = (int)$_POST['vote'];

$user_hash = md5($_SERVER['REMOTE_ADDR'] . session_id());

// Check if user already voted
$stmt = $conn->prepare("SELECT vote FROM votes WHERE post_id=? AND user_hash=?");
$stmt->bind_param("is", $post_id, $user_hash);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    if ($row['vote'] == $vote) {
        // same vote → remove it
        $stmt = $conn->prepare("DELETE FROM votes WHERE post_id=? AND user_hash=?");
        $stmt->bind_param("is", $post_id, $user_hash);
        $stmt->execute();

    } else {
        // opposite vote → update
        $stmt = $conn->prepare("UPDATE votes SET vote=? WHERE post_id=? AND user_hash=?");
        $stmt->bind_param("iis", $vote, $post_id, $user_hash);
        $stmt->execute();
    }

} else {

    // no vote yet → insert
    $stmt = $conn->prepare("INSERT INTO votes (post_id, user_hash, vote) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $post_id, $user_hash, $vote);
    $stmt->execute();

}
?>