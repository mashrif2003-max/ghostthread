<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$post_id = (int)$_POST['post_id'];
$reaction = $_POST['reaction'];

$user_hash = md5($_SERVER['REMOTE_ADDR'] . session_id());

// check if reaction exists
$stmt = $conn->prepare(
    "SELECT id FROM reactions WHERE post_id=? AND user_hash=? AND reaction=?"
);
$stmt->bind_param("iss",$post_id,$user_hash,$reaction);
$stmt->execute();
$result = $stmt->get_result();

if($result->fetch_assoc()){

    // remove reaction
    $stmt = $conn->prepare(
        "DELETE FROM reactions WHERE post_id=? AND user_hash=? AND reaction=?"
    );
    $stmt->bind_param("iss",$post_id,$user_hash,$reaction);
    $stmt->execute();

}else{

    // add reaction
    $stmt = $conn->prepare(
        "INSERT INTO reactions(post_id,user_hash,reaction) VALUES(?,?,?)"
    );
    $stmt->bind_param("iss",$post_id,$user_hash,$reaction);
    $stmt->execute();

}