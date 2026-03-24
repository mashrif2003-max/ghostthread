<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// Generate anonymous user hash
$user_hash = md5($_SERVER['REMOTE_ADDR'] . session_id());

$sql = "
SELECT 
    posts.id,
    posts.content,
    posts.ghost_name,
    posts.whisper,
    COALESCE(SUM(votes.vote),0) AS score,
    COUNT(likes.id) AS like_count,
    MAX(likes.user_hash = ?) AS liked
FROM posts
LEFT JOIN votes ON posts.id = votes.post_id
LEFT JOIN likes ON posts.id = likes.post_id
GROUP BY posts.id
ORDER BY posts.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_hash);
$stmt->execute();
$result = $stmt->get_result();

$posts = [];

while ($row = $result->fetch_assoc()) {

    // Fetch comments
    $cstmt = $conn->prepare(
        "SELECT content FROM comments WHERE post_id = ? ORDER BY id ASC"
    );
    $cstmt->bind_param("i", $row['id']);
    $cstmt->execute();
    $comments = $cstmt->get_result();

    $commentList = [];
    while ($c = $comments->fetch_assoc()) {
        $commentList[] = $c['content'];
    }

    $row['comments'] = $commentList;

    // Fetch reactions
    $rstmt = $conn->prepare(
        "SELECT reaction, COUNT(*) as total 
         FROM reactions 
         WHERE post_id=? 
         GROUP BY reaction"
    );

    $rstmt->bind_param("i", $row['id']);
    $rstmt->execute();
    $rres = $rstmt->get_result();

    $reactions = [];

    while ($r = $rres->fetch_assoc()) {
        $reactions[$r['reaction']] = $r['total'];
    }

    $row['reactions'] = $reactions;

    $posts[] = $row;
}

header('Content-Type: application/json');
echo json_encode($posts);