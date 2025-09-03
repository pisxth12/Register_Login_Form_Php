<?php
    session_start();
    header('Content-Type: application/json');
    include 'db.php';

    if($_SERVER['REQUEST_METHOD']  !=="POST"){
        echo json_encode(['status'=>'error','message'=>'Please fill data']);
        exit;
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if(empty($email) || empty($password)){
        echo json_encode(["error"=>"Input Value"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username , password, image FROM user1 WHERE email=?");
    $stmt->bind_param('s', $email);

    if (!$stmt->execute()) {
    echo json_encode(["status" => "error", "message" => "Query failed"]);
    exit;
        }

    
    $result = $stmt->get_result();
    if($result->num_rows === 1){
        $row =  $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            echo json_encode([
                "status"=> "success",
                "username"=> $row['username'],
                "image"=> $row['image'],
        ]);
        }else{
            echo json_encode([
                "status"=>"error",
                "message"=>"Invalid password"
            ]);
        }
    }else{
         echo json_encode(["status" => "error", "message" => "Email not found"]);
    }

    $stmt->close();
    $conn->close();


?>