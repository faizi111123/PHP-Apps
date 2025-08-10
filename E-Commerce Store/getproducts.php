<?php
// Database connection parameters
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'patakha bazar';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to retrieve products from the database
function getProducts() {
    global $conn;

    $product_query = "SELECT id , category_id, name, price, quantity, imageurl, link FROM products";
    $result = $conn->query($product_query);

    $products = array();

    if ($result && $result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            $products[] = $product;
        }
    }

    return $products;
}
?>
