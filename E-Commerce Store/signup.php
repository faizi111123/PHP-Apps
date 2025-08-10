<?php
   $conn = new mysqli('localhost' , 'root' , '' , 'patakha bazar');
   if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
   } else {
    $txt = $_POST['txt'];
    $email = $_POST['email'];
    $pswd = $_POST['pswd'];
    $stmt = $conn->prepare("INSERT INTO users (username , email , password) 
    values (? , ? , ?)");
    $stmt->bind_param("sss" , $txt , $email , $pswd);
    $stmt->execute();
    $stmt->close();
    $conn->close();
  
    header("Location: http://localhost/db/?signal=user_created"); // Redirect with success message
    exit(); // Make sure no other output is sent
   }
?>
