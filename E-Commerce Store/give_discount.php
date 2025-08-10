
<?php
   $conn = new mysqli('localhost' , 'root' , '' , 'patakha bazar');
   if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
   } else {
    $email = $_POST['email'];
    $stmt = $conn->prepare("INSERT INTO give_discount ( email ) 
    values (?)");
    $stmt->bind_param("s"  , $email );
    $stmt->execute();
    $stmt->close();
    $conn->close();
  
    header("Location: http://localhost/db/home.php"); // Redirect with success message
    exit(); // Make sure no other output is sent
   }
?>
