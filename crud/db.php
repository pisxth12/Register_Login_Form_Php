<?php
    $host = "localhost";
    $user = "root";
    $pass  =  "";
    $db_name = "cruds";

    $conn = new mysqli($host , $user ,$pass , $db_name);

    if($conn->connect_error){
        die("Errror" . $conn->connect_error);
        exit;
    }

?>