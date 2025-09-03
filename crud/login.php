<?php
session_start();
header("Content-Type: application/json");
error_reporting(0);
ini_set('display_errors', 0);

include 'db.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Please fill all fields"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, username, email, password, image FROM user1 WHERE email = ?");
$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    echo json_encode(["status" => "error", "message" => "Query failed"]);
    exit;
}

$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];

        echo json_encode([
            "status" => "success",
            "username" => $row['username'],
            "image" => $row['image']
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Email not found"]);
}

$stmt->close();
$conn->close();
?>
