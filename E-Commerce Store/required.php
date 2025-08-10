<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the sent variables
    $totalproduct = $_POST['payment'];

    // Use the variables as needed
    echo "Total Product: $totalproduct<br>";

    // Other processing...
}

?>
