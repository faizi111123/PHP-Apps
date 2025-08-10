<?php
// Establish a connection to MySQL database
$conn = new mysqli('localhost', 'root', '', 'patakha bazar');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $reviewText = $_POST['review'];   // Assuming 'review' is the name of your review textarea
    $email = $_POST['email'];
    $productId = $_POST['product_id'];   // Retrieve product_id sent as a hidden field

    // Check if the email exists in the users table
    $emailCheckQuery = "SELECT * FROM users WHERE email = '$email'";
    $emailResult = $conn->query($emailCheckQuery);

    if ($emailResult->num_rows > 0) {
        // Email exists in the users table, proceed to insert the review

        // Prepare and execute an SQL statement to insert data into 'review' table
        $stmt = $conn->prepare("INSERT INTO review (review_description, email, product_id) VALUES (?, ?, ?)");

        // Check if the SQL statement is prepared successfully
        if ($stmt) {
            // Bind parameters and execute the statement
            $stmt->bind_param("ssi", $reviewText, $email, $productId);
            $stmt->execute();

            // Close the statement
            $stmt->close();

            // Redirect to a success page after inserting data
            header("Location: http://localhost/db/shop.php?signal=review_submitted");
            exit(); // Stop further execution after redirection
        } else {
            // Handle SQL statement preparation error
            echo "Error: " . $conn->error;
        }
    } else {
        // Email does not exist in the users table
        header("Location: http://localhost/db/shop.php?signal=review_not_submitted");
    }
}

// Close the database connection
$conn->close();
?>
