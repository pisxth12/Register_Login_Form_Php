<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(["status"=>"error","message"=>"Please submit the form."]);
    exit;
}

$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';

if(empty($username) || empty($email) || empty($password) || empty($confirm)){
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
    exit;
}

if($password !== $confirm){
    echo json_encode(["status"=>"error","message"=>"Passwords do not match"]);
    exit;
}

if(strlen($password) < 6){
    echo json_encode(["status"=>"error","message"=>"Password must be at least 6 characters"]);
    exit;
}
if(!preg_match("/[A-Z]/", $password)){
    echo json_encode(["status"=>"error","message"=>"Password must contain at least one uppercase letter"]);
    exit;
}
if(!preg_match("/[0-9]/", $password)){
    echo json_encode(["status"=>"error","message"=>"Password must contain at least one number"]);
    exit;
}

$passwordHashed = password_hash($password, PASSWORD_DEFAULT);

if(!isset($_FILES['image']) || $_FILES['image']['error'] !== 0){
    echo json_encode(["status"=>"error","message"=>"Image upload failed"]);
    exit;
} else {
    $imageDir = 'upload/';
    if(!is_dir($imageDir)){
    }

    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $imageDir . $imageName;

    if(!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
        echo json_encode(["status"=>"error","message"=>"File upload failed"]);
        exit;
    }
}

$stmt = $conn->prepare("INSERT INTO user1 (username, email, password, image) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $username, $email, $passwordHashed, $imageName);

if($stmt->execute()){
    $_SESSION['username'] = $username;
    $_SESSION['image'] = $imageName;

    echo json_encode([
        "status" => "success",
        "message" => "Registered successfully",
        "username" => $username,
        "email" => $email,
        "image" => $imageName
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Registration failed"
    ]);
}

$stmt->close();
$conn->close();
?>
