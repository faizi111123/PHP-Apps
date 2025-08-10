<?php session_start();?>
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
    <!-- script ================================================== -->
    <style>
      .remove-button {
        width: 30px; /* Adjust the button size as needed */
        height: 30px;
        border-radius: 50%; /* Create a circular shape */
        background-color: red; /* Red background color */
        color: white; /* White text color */
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        font-weight: bold;
        font-size: 18px;
    }
    </style>
    <script src="js/modernizr.js"></script>
    <script>
    
    function removefromwishlist(productId, imageUrl) {
    // Prepare the request data object
    const requestData = {
        productId: productId
    };

    // Send an AJAX POST request to remove_from_wishlist.php
    fetch('removefromwishlist.php', {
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
        window.location.reload();
    })
    .catch(error => {
        console.error('Error removing product from wishlist:', error);
        alert('Failed to remove product from wishlist. Please try again.');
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
                          <li><a href="wishlist.html" class="item-anchor">Wishlist</a></li>
                          <li><a href="thank-you.html" class="item-anchor">Thankyou</a></li>
                        </ul>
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

    <section class="site-banner jarallax min-height300 padding-large" style="background: url(images/hero-image.jpg) no-repeat;">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h1 class="page-title">Wishlist</h1>
            <div class="breadcrumbs">
              <span class="item">
                <a href="home.php">Home /</a>
              </span>
              <span class="item">Wishlist</span>
            </div>
          </div>
        </div>
      </div>
    </section>
    <br>
    <hr>

    

    <?php
// Check if user is logged in and get their email
if (isset($_SESSION['email'])) {
    $userEmail = $_SESSION['email'];

    // Database credentials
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

    // Prepare SQL query to fetch distinct products from the wishlist with their details
    $sql = "SELECT w.productid, p.name, p.price, p.imageurl ,p.link
            FROM wishlist w
            INNER JOIN products p ON w.productid = p.id
            WHERE w.useremail = '$userEmail'
            GROUP BY w.productid";
    
    $result = $conn->query($sql);

// Check if there are products in the wishlist
if ($result->num_rows > 0) {
  echo '<section id="featured-products" class="product-store padding-large">';
  echo '<div class="container">';
  echo '<div class="section-header d-flex flex-wrap align-items-center justify-content-between">';
  echo '<h2 class="section-title">Products</h2>';
  echo '<div class="btn-wrap">';
  // Additional buttons or actions can be added here
  echo '</div>';
  echo '</div>';
  echo '<div class="swiper product-swiper overflow-hidden">';
  echo '<div class="swiper-wrapper">';

  // Loop through each distinct product in the wishlist
  // Loop through each distinct product in the wishlist
while ($row = $result->fetch_assoc()) {
  $productId = $row['productid'];
  $productName = htmlspecialchars($row['name']);
  $productPrice = htmlspecialchars($row['price']);
  $productImage = htmlspecialchars($row['imageurl']);
  $productLink = htmlspecialchars($row['link']);

  echo '<div class="swiper-slide">';
  echo '<div class="product-item">';
  echo '<div class="remove-button" onclick="removefromwishlist(' . $productId . ', \'' . $productImage . '\')">-</div>'; // Minus sign remove button
  echo '<div class="image-holder">';
  echo '<img src="images/' . $productImage . '" alt="' . $productName . '" class="product-image">';
  echo '</div>';
  echo '<div class="product-detail">';
  echo '<h3 class="product-title">';
  echo '<a href="product.php?id=' . $productId . '">' . $productName . '</a>'; // Link to product detail page
  echo '</h3>';
  echo '<div class="item-price text-primary">' . $productPrice . '/-</div>';
  echo '</div>';
  echo '</div>';
  echo '</div>';
}

  

    echo '</div>'; // Closing swiper-wrapper
    echo '</div>'; // Closing swiper product-swiper
    echo '<div class="swiper-pagination"></div>';
    echo '</div>'; // Closing container
    echo '</section>'; // Closing featured-products section
} else {
    echo "No products found in your wishlist.";
}


    // Close the database connection
    $conn->close();
} else {
    echo "User not logged in.";
}
?>



    <hr>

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