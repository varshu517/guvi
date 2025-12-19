<?php
header('Content-Type: application/json');
ob_clean();

require_once 'db.php';

$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === "" || $password === "") {
    echo json_encode(['status' => 'fail', 'message' => 'Please fill all fields']);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password'])) {
    
        $token = bin2hex(random_bytes(32));
        
        $sessionData = json_encode([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name']
        ]);
        
        $redis->setex("session:$token", 1800, $sessionData);
        
        echo json_encode([
            'status' => 'success',
            'token' => $token,
            'message' => 'Login successful'
        ]);
    } else {
        echo json_encode(['status' => 'fail', 'message' => 'Invalid email or password']);
    }
} else {
    echo json_encode(['status' => 'fail', 'message' => 'Invalid email or password']);
}

$stmt->close();
$conn->close();
$redis->close();
exit;
?>
