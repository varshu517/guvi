<?php
header('Content-Type: application/json');
ob_clean();

$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

$token = $_POST['token'] ?? '';

if ($token !== "") {
    $redis->del("session:$token");
    echo json_encode(['status' => 'success', 'message' => 'Logged out successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Token missing']);
}

$redis->close();
exit;
?>

