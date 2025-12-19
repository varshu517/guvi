<?php
header('Content-Type: application/json');
ob_clean();

require_once 'db.php';
require_once 'mongodb.php';

$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

$token = $_POST['token'] ?? '';

if ($token === "") {
    echo json_encode(['status' => 'error', 'message' => 'Token missing']);
    exit;
}

$sessionData = $redis->get("session:$token");

if (!$sessionData) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired session']);
    $redis->close();
    exit;
}

$userData = json_decode($sessionData, true);
$userId = $userData['user_id'];

if ($mongoCollection !== null) {
    try {
        $profile = $mongoCollection->findOne(['user_id' => (int)$userId]);
        
        if ($profile) {
            $profileArray = [
                'status' => 'success',
                'name' => $profile['name'] ?? '',
                'email' => $profile['email'] ?? '',
                'age' => $profile['age'] ?? '',
                'dob' => $profile['dob'] ?? '',
                'contact' => $profile['contact'] ?? ''
            ];
            echo json_encode($profileArray);
            $redis->close();
            $conn->close();
            exit;
        }
    } catch (Exception $e) {
    
    }
}

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

echo json_encode([
    'status' => 'success',
    'name' => $user['name'] ?? '',
    'email' => $user['email'] ?? '',
    'age' => '',
    'dob' => '',
    'contact' => ''
]);
$stmt->close();

$redis->close();
$conn->close();
exit;
?>

