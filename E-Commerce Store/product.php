<!DOCTYPE html>

<html lang="en">
  <head>
    <title>Patakha Bazar</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <link rel="stylesheet" type="text/css" href="css/normalize.css">
    <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css">
    <link rel="stylesheet" type="text/css" media="all" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/vendor.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
    /* Styling for the form */
    form {
        padding: 0 20px; /* Adjust padding for the form */
        max-width: 600px; /* Set maximum width for the form */
        margin: 0 auto; /* Center align the form */
    }

    /* Styling for form labels */
    label {
        display: block; /* Display labels as block elements */
        margin-bottom: 5px; /* Add spacing below labels */
        color: #666; /* Greyish color for labels */
    }

    /* Styling for form inputs */
    input[type="email"],
    textarea {
        width: 100%; /* Full width for inputs */
        padding: 10px; /* Add padding to inputs */
        margin-bottom: 15px; /* Add spacing below inputs */
        border: 1px solid #ccc; /* Add border for inputs */
        border-radius: 8px; /* Add border radius for rounded edges */
        background-color:#67676F; /* Dark background color */
        color: #fff; /* White text color */
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); /* Add subtle box shadow */
    }

    /* Styling for placeholder text in inputs */
    input[type="email"]::placeholder,
    textarea::placeholder {
        color: #ccc; /* Dull white color for placeholder text */
    }

    /* Styling for submit button */
    button[type="submit"] {
        background-color: #007bff; /* Blue background color */
        color: #fff; /* White text color */
        border: none; /* Remove border */
        padding: 10px 20px; /* Add padding to button */
        border-radius: 5px; /* Add border radius */
        cursor: pointer; /* Show pointer cursor on hover */
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); /* Add subtle box shadow */
    }

    /* Styling for submit button on hover */
    button[type="submit"]:hover {
        background-color: #0056b3; /* Darker blue on hover */
    }
</style>
    <script src="js/modernizr.js"></script>
    <script>

    function addToWishlist(productId, imageUrl) {
    // Prepare the request data object
    const requestData = {
        productId: productId,
        imageUrl: imageUrl
    };

    // Send an AJAX POST request to addtowishlist.php
    fetch('addtowishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => {
        if (response.ok) {
            return response.text(); // Extract response text
        } else {
            throw new Error('Network response was not ok.');
        }
    })
    .then(data => {
        console.log(data); // Log response data (if needed)
        alert('Product added to wishlist successfully!');
    })
    .catch(error => {
        console.error('Error adding product to wishlist:', error);
        alert('Failed to add product to wishlist. Please try again.');
    });
}
</script>

<script src="js/modernizr.js"></script>
<script>
  //Add to cart start from here (Faizi)
function addtocart1(productId, imageUrl) {
    // Prepare the request data object
    const requestData = {
        productId: productId,
        imageUrl: imageUrl
    };

    // Send an AJAX POST request to addtocart.php
    fetch('addtocart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(requestData)
    })
    .then(response => {
        if (response.ok) {
     
            return response.text(); // Extract response text
        } else {
            throw new Error('Network response was not ok.');
        }
    })
    .then(data => {
        console.log(data); // Log response data (if needed)
        
        alert('Product added to cart successfully!');
    })
    .catch(error => {
        console.error('Error adding product to cart:', error);
        alert('Failed to add product to cart. Please try again.');
    });
}
    </script>

  </head>
  <body>

    <div class="preloader-wrapper">
      <div class="preloader">
      </div>
    </div>

    <div class="search-popup">
      <div class="search-popup-container">

      <form role="search" method="get" class="search-form" action="searchresult.php">
    <input type="search" id="search-form" class="search-field" placeholder="Type and press enter" value="" name="s" />
    <button type="submit" class="search-submit"><i class="icon icon-search"></i></button>
</form>
       
        <?php
                // Database connection parameters
                $servername = 'localhost';
                $username = 'root';
                $password = '';
                $dbname = 'patakha bazar';

                // Establish database connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Array to store category names based on IDs 2 to 8
                $categoryNames = [];

                // Loop to fetch category names for IDs 2 to 8
                for ($categoryId = 2; $categoryId <= 8; $categoryId++) {
                    $product_query = "SELECT name FROM categories WHERE id = $categoryId";
                    $result = $conn->query($product_query);

                    // Check if category exists for the current ID
                    if ($result && $result->num_rows > 0) {
                        $product = $result->fetch_assoc();
                        $categoryNames[$categoryId] = htmlspecialchars($product['name']);
                    } else {
                        // If category does not exist, set a default name (optional)
                        $categoryNames[$categoryId] = "Category Not Found";
                    }
                }

                // Close the database connection
                $conn->close();
                ?>
        <h5 class="cat-list-title">Browse Categories</h5>
        
        <b>
        <ul class="cat-list">
          <li class="cat-list-item">
            <a href="shop.php?tab=shoes" title="Men Jackets" ><?php echo $categoryNames[2]?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=tshirts" title="Fashion"><?php echo $categoryNames[3]?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=pants" title="Casual Wears"><?php echo $categoryNames[4]?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=hoodie" title="Women"><?php echo $categoryNames[5]?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=suits" title="Trending"><?php echo $categoryNames[6]?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=jackets" title="Hoodie"><?php echo $categoryNames[7]?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=accessories" title="Kids"><?php echo $categoryNames[8]?></a>
          </li>
        </ul>
    </b>
      </div>
      </div>
    <header id="header">
      <div id="header-wrap">
        <nav class="secondary-nav border-bottom">
          <div class="container">
            <div class="row d-flex align-items-center">
              <div class="col-md-4 header-contact">
                <p style="color:white;">Let's talk! <strong>+92 3491713056</strong>
                </p>
              </div>
              <div class="col-md-4 shipping-purchase text-center">
                <p style="color:white;">Free shipping on a purchase value of 5000/-</p>
              </div>
              <div class="col-md-4 col-sm-12 user-items">
                <ul class="d-flex justify-content-end list-unstyled">
                  <li>
                    <a href="login.php">
                      <i class="icon icon-user"></i>
                    </a>
                  </li>
                  <li>
                    <a href="cart.php">
                      <i class="icon icon-shopping-cart"></i>
                    </a>
                  </li>
                  <li>
                    <a href="wishlist.php">
                      <i class="icon icon-heart"></i>
                    </a>
                  </li>
                  <li class="user-items search-item pe-3">
                    <a href="#" class="search-button">
                      <i class="icon icon-search"></i>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </nav>
        <nav class="primary-nav padding-small">
          <div class="container">
            <div class="row d-flex align-items-center">
              <div class="col-lg-2 col-md-2">
                <div class="main-logo">
                  <a href="home.php">
                    <img src="images/logoo.png" alt="logo" width ="315px" height ="204px">
                  </a>
                </div>
              </div>
              <div class="col-lg-10 col-md-10">
                <div style= "  font-size: 20px; " class="navbar">

                  <div id="main-nav" class="stellarnav d-flex justify-content-end right">
                    <ul class="menu-list">

                      <li><a href="home.php" class="item-anchor" data-effect="home">home</a></li>


                      <li><a href="about.html" class="item-anchor active" data-effect="About">About</a></li>

                      <li><a href="shop.php" class="item-anchor">Shop</a></li>


                      <li class="menu-item has-sub">
                        <a href="#" class="item-anchor d-flex align-item-center" data-effect="Pages">Pages<i class="icon icon-chevron-down"></i></a>
                        <ul class="submenu">
                        <li><a href="account.html" class="item-anchor">Account</a></li>
                          <li><a href="cart.php" class="item-anchor">Cart</a></li>
                          <li><a href="wishlist.php" class="item-anchor">Wishlist</a></li>
                          <li><a href="thank-you.html" class="item-anchor">Thankyou</a></li>
                      </li>

                      <li><a href="contact.html" class="item-anchor" data-effect="Contact">Contact</a></li>


                      <li class="menu-item has-sub">
                        <a href="http://localhost/db/" class="item-anchor" data-effect="Register">Sign up<i></i></a>
                        
                      </li>


                    </ul>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </header>
     <hr>


     <?php
// Database connection parameters
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'patakha bazar';

// Establish database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve product details based on product ID (e.g., 2)
$productId = intval($_GET['id']);
$product_query = "SELECT name, price, imageurl, description , quantity FROM products WHERE id = $productId";
$result = $conn->query($product_query);

// Check if product exists
if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
    $productName = htmlspecialchars($product['name']);
    $productPrice = htmlspecialchars($product['price']);
    $productimage = htmlspecialchars($product['imageurl']);
    $productquantity = htmlspecialchars($product['quantity']);
    $productDescription = htmlspecialchars($product['description']);
} else {
    // Handle case where product is not found
    $productName = "Product Not Found";
    $productPrice = "0.00";
    $productDescription = "This product is not available.";
}

// Close the database connection
$conn->close();
?>
     <div class="product-section">
    <center>
        <div class="product-wrapper">
            <div class="product-image">
            <img src="images/<?php echo htmlspecialchars($productimage); ?>" alt="White sneakers" style="max-width: 600px; max-height: 600px; margin-top: 20px; border: 4px solid #000000; border-radius: 15px;">
            </div>
            <div class="product-details">
                <h2><?php echo htmlspecialchars($productName); ?></h2>
                <p class="price">
                  <?php
                  if (htmlspecialchars($productquantity) == 0) {
                      echo "sold out";
                  } else {
                      echo htmlspecialchars($productPrice) . '/-'; // Assuming $productPrice is a variable containing the price
                  }
                  ?>
              </p>
                <div class="product-actions">
                    <button class="add-to-wishlist" onclick="addToWishlist(<?php echo $productId; ?>, 'images/<?php echo htmlspecialchars($productimage); ?>')">Add to Wishlist</button>
                    
                    <button class="add-to-cart" onclick="addtocart1(<?php echo $productId; ?>, 'images/<?php echo htmlspecialchars($productimage); ?>')">Add to Cart</button>
                </div>
                <br>
                <hr>
                <br>

                <h2>REVIEWS</h2>
                <br>
                <?php
// Establish a connection to MySQL database
                          $conn = new mysqli('localhost', 'root', '', 'patakha bazar');
                          $productId = intval($_GET['id']);
                          // Check connection
                          if ($conn->connect_error) {
                              die("Connection failed: " . $conn->connect_error);
                          }

                          // Construct the SQL query to fetch review description and associated user's username
                          $query = "SELECT r.review_description, u.username FROM review AS r INNER JOIN users AS u ON r.email = u.email where product_id = $productId" ;

                          // Execute the query
                          $result = $conn->query($query);

                          // Check if there are any rows returned by the query
                          if ($result->num_rows > 0) {
                              // Output each row

                              while ($row = $result->fetch_assoc()) {
                                  $reviewDescription = $row['review_description'];
                                  $username = $row['username'];

                                  // Display the review information
                                  echo "<p><strong>$username:</strong> $reviewDescription</p>";
                                  echo '<hr style="width:40%;">';
                                }
                          } else {
                              // If no rows are returned, display a message
                              echo "No reviews found.";
                          }

                          // Close the database connection
                          $conn->close();
                          ?>
                          <br>
                          <hr>
                <h2 >Product description</h2>
                <p style="padding: 0 500px;"><?php echo htmlspecialchars($productDescription); ?></p>

                <hr><br><br>
                        
                
<h3 style="color:white;" >What do you think</h3>
<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'patakha bazar';

// Establish database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for product ID in URL parameter
if (isset($_GET['id'])) {
    $productId = intval($_GET['id']);

    // Close the database connection
    $conn->close();
} else {
    // No product ID provided in URL
    echo "Product ID not specified.";
    exit; // Stop script execution
}
?>

<form action="review.php" method="post">
    <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
    
    <label style= "color:white;" for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" required="@">
    
    <label style= "color:white" for="review">Review:</label>
    <textarea id="review" name="review" rows="4" placeholder="Write your review here..." required></textarea>
    
    <button type="submit">Submit Review</button>
</form>

              
            </div>
        </div>
    </center>
</div>
  
      
    <br>


    <footer id="footer">
      <div class="container">
        <div class="footer-menu-list">
          <div class="row d-flex flex-wrap justify-content-between">
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="footer-menu">
                <h5 style="color:white;" class="widget-title">Patakha Bazar</h5>
                <ul class="menu-list list-unstyled">
                  <li class="menu-item">
                    <a>About us</a>
                  </li>
                  <li class="menu-item">
                    <a>Conditions </a>
                  </li>
              
                  <li class="menu-item">
                    <a >Affiliate Programme</a>
           
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="footer-menu">
                <h5 style="color:white;" class="widget-title">Customer Service</h5>
                <ul class="menu-list list-unstyled">
                  <li class="menu-item">
                    <a>FAQ</a>
                  </li>
                  <li class="menu-item">
                    <a >Contact</a>
                  </li>
                  <li class="menu-item">
                    <a >Privacy Policy</a>
                  </li>
                  <li class="menu-item">
                    <a>Returns & Refunds</a>
                  </li>
               
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="footer-menu">
                <h5 style="color:white;" class="widget-title">Contact Us</h5>
                <p>Do you have any questions or suggestions? <a  class="email">patakhabazar@gmail.com</a>
                </p>
                <p>Do you need assistance? Give us a call. <br>
                  <strong>+92 3491713056</strong>
                </p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
              <div class="footer-menu">
                <h5 style="color:white;" class="widget-title">Since 2024</h5>
                <p>Thank you for visiting! <br>Explore our site for more information. <br>Connect with us on <br>social media.</p>
                <div class="social-links">
                  <ul class="d-flex list-unstyled">
                    <li>
                      <a >
                        <i style="color:white;" class="icon icon-facebook"></i>
                      </a>
                    </li>
                    <li>
                      <a>
                        <i style="color:white;" class="icon icon-twitter"></i>
                      </a>
                    </li>
                    <li>
                      <a >
                        <i style="color:white;" class="icon icon-youtube-play"></i>
                      </a>
                    </li>
                    <li>
                      <a >
                        <i style="color:white;" class="icon icon-behance-square"></i>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <hr>
    </footer>

    <div id="footer-bottom">
      <div class="container">
        <div class="d-flex align-items-center flex-wrap justify-content-between">
          <div class="copyright">
            <p>| Haris Naveed | Hassan Sattar | Faizan Arif |
            </p>
          </div>
          <div class="payment-method">
            <p>Payment options :</p>
            <div class="card-wrap">
              <img src="images/visa-icon.jpg" alt="visa">
              <img src="images/mastercard.png" alt="mastercard">
              <img src="images/american-express.jpg" alt="american-express">
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>


