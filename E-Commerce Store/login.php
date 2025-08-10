<?php

session_start();
// Database connection
$conn = new mysqli('localhost', 'root', '', 'patakha bazar');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve email and password from the form
$email = $_POST['email'];
$password = $_POST['pswd'];


// Query the database to check if the credentials are valid
$query = "SELECT email, password FROM users WHERE email = '$email' AND password = '$password'";
$result = $conn->query($query);


if ($result->num_rows > 0) {
    $_SESSION['email'] = $_POST['email'];
    // If credentials are valid, display a success message
    echo "<script>alert('Login successful');</script>";
    // Redirect to Doctors.php
    header("Location: http://localhost/db/home.php");
} else {
    // If credentials are invalid, display an error message
    echo "<script>alert('Invalid email or password');</script>";
    // Redirect back to the login page
    header("Location: http://localhost/db/?signal=invalid");
}


$conn->close();
?>
