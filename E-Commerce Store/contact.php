<?php
   $conn = new mysqli('localhost' , 'root' , '' , 'patakha bazar');
   if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
   } else {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $messege = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO feedback (name , email , message) 
    values (? , ? , ?)");
    $stmt->bind_param("sss" , $name , $email , $messege);
    $stmt->execute();
    $stmt->close();
    $conn->close();
  
    header("Location: http://localhost/db/contact.html"); // Redirect with success message
    exit(); // Make sure no other output is sent
   }
?>
