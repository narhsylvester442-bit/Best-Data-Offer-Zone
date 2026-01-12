<?php
session_start();
require "db.php";

/*
  Expected:
  - user is logged in
  - user_id stored in session
*/

if (!isset($_SESSION['uid'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$user_id = intval($_SESSION['uid']);

/* Fetch wallet balance */
$stmt = $conn->prepare("SELECT wallet FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["wallet" => 0]);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    "wallet" => number_format($row['wallet'], 2)
]);