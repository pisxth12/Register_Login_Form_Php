<?php
session_start();
header('Content-Type: application/json');

if(isset($_SESSION['username']) && isset($_SESSION['image'])){
    echo json_encode(['status'=>'success','username'=>$_SESSION['username'],'image'=>$_SESSION['image']]);
}else{
    echo json_encode(['status'=>'error']);
}
?>
