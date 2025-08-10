
<head>
    <link rel="stylesheet" type="text/css" media="all" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" media="all" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
</head>
<style>
@import url('https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap');

* {
    margin: 0;  
    padding: 0;
    box-sizing: border-box;
    font-family: 'Montserrat', sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(to bottom, #2e5797, #2e5797, #010519);

    padding: 30px 10px;
}

.card {
    max-width: 500px;
    margin: auto;
    color: black;
    border-radius: 20 px;
}

p {
    margin: 0px;
}

.container .h8 {
    font-size: 30px;
    font-weight: 800;
    text-align: center;
}

.btn.btn-primary {
    width: 100%;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 15px;
    background-image:    linear-gradient(to right, #2e5797, #2e5797, #0d1858);
    border: none;
    transition: 0.5s;
    background-size: 200% auto;

}


.btn.btn.btn-primary:hover {
    background-position: right center;
    color: #fff;
    text-decoration: none;
}



.btn.btn-primary:hover .fas.fa-arrow-right {
    transform: translate(15px);
    transition: transform 0.2s ease-in;
}

.form-control {
    color: white;
    background-color:#2e5797;
    border: 2px solid transparent;
    height: 60px;
    padding-left: 20px;
    vertical-align: middle;
}

.form-control:focus {
    color: white;
    background-color: #0C4160;
    border: 2px solid #2d4dda;
    box-shadow: none;
}

.text {
    font-size: 14px;
    font-weight: 600;
}

::placeholder {
    font-size: 14px;
    font-weight: 600;
}
</style>

<?php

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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $first_name = isset($_POST['first_name']) ? htmlspecialchars($conn->real_escape_string($_POST['first_name'])) : '';
    $last_name = isset($_POST['last_name']) ? htmlspecialchars($conn->real_escape_string($_POST['last_name'])) : '';
    $phone_number = isset($_POST['phone_number']) ? htmlspecialchars($conn->real_escape_string($_POST['phone_number'])) : '';
    $address = isset($_POST['address']) ? htmlspecialchars($conn->real_escape_string($_POST['address'])) : '';
    $card_no = isset($_POST['card_no']) ? htmlspecialchars($conn->real_escape_string($_POST['card_no'])) : '';
    $expiry = isset($_POST['expiry']) ? htmlspecialchars($conn->real_escape_string($_POST['expiry'])) : '';
    $cvv = isset($_POST['cvv']) ? htmlspecialchars($conn->real_escape_string($_POST['cvv'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($conn->real_escape_string($_POST['email'])) : '';
    
    
    
    // Fetch user ID from the user table based on email
    $sql_select = "SELECT id FROM users WHERE email='$email'";
    $result = $conn->query($sql_select);

    if ($result->num_rows > 0) {
        // If user found, update user data in table
        $row = $result->fetch_assoc();
        $user_id = $row['id'];

        $sql_check_phone = "SELECT * FROM users WHERE phone_number = '$phone_number'";
        $result_phone = $conn->query($sql_check_phone);
        if($result_phone->num_rows==0)
        {
        $sql_update = "UPDATE users SET first_name='$first_name', last_name='$last_name', phone_number='$phone_number', address='$address' WHERE id=$user_id";
        $conn->query($sql_update);
    }
        else
        {
            echo '<script>alert("phone number alredy exists")</script>';
        }
        $sql_check_card = "SELECT * FROM card_table WHERE card_number = '$card_no'";
        $result_card = $conn->query($sql_check_card);
        if ($result_card->num_rows<=  0) {
            $sql_insert_card = "INSERT INTO card_table (user_id, card_number, expiry, cvv)
                                    VALUES ('$user_id', '$card_no', '$expiry', '$cvv')";
            if ($conn->query($sql_insert_card) === TRUE) {
                echo '<script>alert("Card added successfully")</script>';
              
            } else {
                echo '<script>alert("Error: ' . $conn->error . '")</script>';
              
            }
        } else {
            echo '<script>alert("Card already exists")</script>';
            
        }
        header("Location: cart.php");

}

}


?>

<div class="container p-0">
    <div class="card px-4">
        <p class="h8 py-3">User Details</p>
        <div class="row gx-3">

        <form method="post">
    <div class="col-6">
        <div class="d-flex flex-column">
            <p class="text mb-1">First Name</p>
            <input class="form-control mb-3" type="text" placeholder="First Name" name="first_name">
        </div>
    </div>
    <div class="col-6">
        <div class="d-flex flex-column">
            <p class="text mb-1">Last Name</p>
            <input class="form-control mb-3" type="text" placeholder="Last Name" name="last_name">
        </div>
    </div>
    <div class="col-6">
        <div class="d-flex flex-column">
            <p class="text mb-1">Email</p>
            <input class="form-control mb-3" type="text" placeholder="Email@example.com" name="email">
        </div>
    </div>
    <div class="col-12">
        <div class="d-flex flex-column">
            <p class="text mb-1">Phone Number</p>
            <input class="form-control mb-3" type="tel" placeholder="+92XXXXXXXX" name="phone_number">
        </div>
    </div>
    <div class="col-12">
        <div class="d-flex flex-column">
            <p class="text mb-1">Address</p>
            <input class="form-control mb-3" type="text" placeholder="Address" name="address">
        </div>
    </div>
    <div class="col-12">
        <div class="d-flex flex-column">
            <p class="text mb-1">Card Number</p>
            <input class="form-control mb-3" type="text" placeholder="xxxxxxxxxxxxxxxx" name="card_no" autocomplete="off">

            
        </div>
    </div>
    <div class="col-6">
        <div class="d-flex flex-column">
            <p class="text mb-1">Expiry</p>
            <input class="form-control mb-3" type="date" placeholder="MM/dd/YYYY" name="expiry">
        </div>
    </div>
    <div class="col-6">
        <div class="d-flex flex-column">
            <p class="text mb-1">CVV/CVC</p>
            <input class="form-control mb-3 pt-2 " type="password" placeholder="***" name="cvv">
        </div>
    </div>
   
    <div class="col-12">
        <button type="submit" class="btn btn-primary" >Submit</button>

        <br>
    </div>
</form>




