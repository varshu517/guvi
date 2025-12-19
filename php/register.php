<?php
header('Content-Type: text/plain');
ob_clean();

require_once 'db.php';
require_once 'mongodb.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($name === "" || $email === "" || $password === "") {
    echo "empty";
    exit;
}

$checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    echo "exist";
    $checkStmt->close();
    $conn->close();
    exit;
}
$checkStmt->close();

$hash = password_hash($password, PASSWORD_DEFAULT);

$insertStmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$insertStmt->bind_param("sss", $name, $email, $hash);

if ($insertStmt->execute()) {
    $userId = $conn->insert_id;
    
    if ($mongoCollection !== null) {
        try {
            $profileData = [
                'user_id' => $userId,
                'email' => $email,
                'name' => $name,
                'age' => '',
                'dob' => '',
                'contact' => ''
            ];
            $mongoCollection->insertOne($profileData);
        } catch (Exception $e) {
            
        }
    }
    echo "success";
} else {
    echo "error";
}

$insertStmt->close();
$conn->close();
exit;
?>

