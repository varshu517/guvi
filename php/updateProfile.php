<?php
header('Content-Type: application/json');
ob_clean();

require_once 'db.php';
require_once 'mongodb.php';

$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

$token   = $_POST['token'] ?? '';
$name    = $_POST['name'] ?? '';
$age     = $_POST['age'] ?? '';
$dob     = $_POST['dob'] ?? '';
$contact = $_POST['contact'] ?? '';

if ($token === '') {
    echo json_encode(['status' => 'error', 'message' => 'Token missing']);
    exit;
}

$sessionData = $redis->get("session:$token");
if (!$sessionData) {
    echo json_encode(['status' => 'error', 'message' => 'Session expired']);
    exit;
}

$userData = json_decode($sessionData, true);
$userId = (int)$userData['user_id'];
$email  = $userData['email'];

$age = $age !== '' ? (int)$age : null;
$dob = $dob !== '' ? $dob : null;

if ($name !== '') {
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $userId);
    $stmt->execute();
    $stmt->close();
}
$mongoCollection->updateOne(
    ['user_id' => $userId],
    [
        '$set' => [
            'user_id' => $userId,
            'email' => $email,
            'name' => $name,
            'age' => $age,
            'dob' => $dob,
            'contact' => $contact
        ]
    ],
    ['upsert' => true]
);

if ($name !== '') {
    $userData['name'] = $name;
    $redis->setex("session:$token", 1800, json_encode($userData));
}

echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully']);

$redis->close();
$conn->close();
exit;
