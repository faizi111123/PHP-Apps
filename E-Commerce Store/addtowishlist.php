<?php
session_start();

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the JSON data sent from JavaScript
    $requestData = json_decode(file_get_contents('php://input'));

    // Check if the required data is present in the request
    if (isset($requestData->productId) && isset($requestData->imageUrl)) {
        // Extract productId and imageUrl from the requestData
        $productId = $requestData->productId;
        $imageUrl = $requestData->imageUrl;

        // Retrieve user ID from session (assuming it's stored as 'userid')
        $userId = $_SESSION['email'];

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

        // Prepare an SQL statement to insert data into the 'wishlist' table
        $stmt = $conn->prepare("INSERT INTO wishlist (useremail, productid) VALUES (?, ?)");
        $stmt->bind_param("si", $userId, $productId);

        // Execute the prepared statement
        if ($stmt->execute()) {
            // Insertion successful
            echo "Product added to wishlist successfully!";
        } else {
            // Insertion failed
            echo "Error adding product to wishlist: " . $stmt->error;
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
