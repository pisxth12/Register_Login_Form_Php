<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if($_SERVER['REQUEST_METHOD'] !=="POST"){
    echo json_encode([
        "status"=>"error",
        "message"=>"Plz input form data",
        
    ]);
    exit;
}

$username = $_POST['username'] ?? '' ;
$email = $_POST['email'] ?? '' ;
$password= $_POST['password'] ?? '' ;
$confirm= $_POST['confirm'] ?? '' ;

if(empty($username) || empty($email) || empty($password) ||  empty($confirm)){
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
    exit;
}

if($confirm !== $password){
    echo json_encode([
        "status"=>"error",
        "message"=>"Password not match"
    ]);
    exit;
}
if(!preg_match("/[A-Z]/" , $password)){
    echo json_encode(["status"=>"error","message"=>"1 Uppercase char"]);
    exit;
}

if(!preg_match("/[1-9]/",$password)){
    echo json_encode(["status"=>"error" , "message"=>"Atleast 1 number"]);
    exit;
}

   $passwordHashed = password_hash($password , PASSWORD_DEFAULT);


   $imageName = '';
   if(isset($_FILES['image']) && $_FILES['image']['name']){
    $imageDir = 'upload/';
    if(!is_dir($imageDir)){
        mkdir($imageDir ,0777 ,true);
    }
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $imageDir  . $imageName;
    if(!move_uploaded_file($_FILES['image']['tmp_name'],$targetFile)){
        echo json_encode([
            "status"=>"error",
            "message"=>"Uploading failed"
        ]);
        exit;
        
    }
}

    $stmt= $conn->prepare("INSERT  INTO user1 (username , email , password , image) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss', $username , $email , $passwordHashed , $imageName);
    if($stmt->execute()){
        $_SESSION['username'] =  $username;
        $_SESSION['image'] = $imageName;
        echo json_encode([
            "status"=>"success",
            "message"=> "Register success",
            "email"=> $email,
            "image" => $imageName
        ]);
        
        exit;
    }else{
        echo json_encode([
            "status"=>"error",
            "message"=>"Register failed"
        ]);
        exit;
    }

    $stmt->close();
    $conn->close();

   

?>