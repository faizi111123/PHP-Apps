<?php
session_start();

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the JSON data sent from JavaScript
    $requestData = json_decode(file_get_contents('php://input'));

    // Check if the required data is present in the request
    if (isset($requestData->productId)) {
        // Extract productId from the requestData
        $productId = $requestData->productId;

        // Retrieve user email from session
        $userEmail = $_SESSION['email'];

        // Database connection parameters
        $servername = 'localhost';
        $username = 'root';
        $password = '';
        $dbname = 'patakha bazar'; // Replace with your database name

        // Create a new database connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare SQL statement to delete the product from wishlist
        $stmt = $conn->prepare("DELETE FROM wishlist WHERE useremail = ? AND productid = ?");
        $stmt->bind_param("si", $userEmail, $productId);

        // Execute the prepared statement
        if ($stmt->execute()) {
            // Deletion successful
        } else {
            // Deletion failed
            echo "Error removing product from wishlist: " . $stmt->error;
        }

        // Close the statement and database connection
        $stmt->close();
        $conn->close();
    } else {
        // Invalid data received
        echo "Invalid data received.";
    }
} else {
    // Invalid request method
    echo "Invalid request method.";
}
?>
