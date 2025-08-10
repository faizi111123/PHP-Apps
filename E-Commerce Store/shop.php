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
    <!-- script
    ================================================== -->
    <script src="js/modernizr.js"></script>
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
            <a href="shop.php?tab=shoes" title="Men Jackets" ><?php echo $categoryNames[2] ?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=tshirts" title="Fashion"><?php echo $categoryNames[3] ?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=pants" title="Casual Wears"><?php echo $categoryNames[4] ?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=hoodie" title="Women"><?php echo $categoryNames[5] ?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=suits" title="Trending"><?php echo $categoryNames[6] ?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=jackets" title="Hoodie"><?php echo $categoryNames[7] ?></a>
          </li>
          <li class="cat-list-item">
            <a href="shop.php?tab=accessories" title="Kids"><?php echo $categoryNames[8] ?></a>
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
                <p style="color:white;">Let's talk! <strong>+92 34917173056</strong>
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
                <div style= "  font-size: 20px;" class="navbar">

                  <div id="main-nav" class="stellarnav d-flex justify-content-end right">
                    <ul class="menu-list">

                      <li><a href="home.php" class="item-anchor" data-effect="home">home</a></li>


                      <li><a href="about.html" class="item-anchor" data-effect="About">About</a></li>

                      <li><a href="shop.php" class="item-anchor">Shop</a></li>


                      <li class="menu-item has-sub">
                        <a href="#" class="item-anchor d-flex align-item-center" data-effect="Pages">Pages<i class="icon icon-chevron-down"></i></a>
                        <ul class="submenu">
                        <li><a href="account.html" class="item-anchor">Account</a></li>
                          <li><a href="cart.php" class="item-anchor">Cart</a></li>
                          <li><a href="wishlist.php" class="item-anchor">Wishlist</a></li>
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

    <section class="site-banner jarallax min-height300 padding-large" style="background: url(images/hero-image.jpg) no-repeat; background-position: top;">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <h1 class="page-title">Shop page</h1>
            <div class="breadcrumbs">
              <span class="item">
                <a href="home.php">Home /</a>
              </span>
              <span class="item">Shop</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="shopify-grid padding-large">
      <div class="container">
        <div class="row">

          <section id="selling-products" class="col-md-9 product-store">
            
         
            <div class="container">
              <ul class="tabs list-unstyled">
                <li data-tab-target="#alll" class="active tab">All</li>
                <li data-tab-target="#shoes" class="tab"><?php echo $categoryNames[2] ?></li>
                <li data-tab-target="#tshirts" class="tab"><?php echo $categoryNames[3] ?></li>
                <li data-tab-target="#pants" class="tab"><?php echo $categoryNames[4] ?></li>
                <li data-tab-target="#hoodie" class="tab"><?php echo $categoryNames[5] ?></li>
                <li data-tab-target="#suits" class="tab"><?php echo $categoryNames[6] ?></li>
                <li data-tab-target="#jackets" class="tab"><?php echo $categoryNames[7] ?></li>
                <li data-tab-target="#accessories" class="tab"><?php echo $categoryNames[8] ?></li>
              </ul>
              <div class="tab-content">

                <div id="alll" data-tab-content class="active">
                  <div class="row d-flex flex-wrap">

                  <?php
        // Include database connection file
        include 'getproducts.php';

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
              echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center" onclick="addtocart1(' . $productId . ', \'' . $productImageUrl . '\')">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
                    
                  </div>
                </div>

                <div id="shoes" data-tab-content>
                  <div class="row d-flex flex-wrap">


                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 2) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
             
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center" onclick="addtocart1(' . $productId . ', \'' . $productImageUrl . '\')">Add to Cart</button>';
           
              }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>

              </div>
              </div>
              
                



                <div id="tshirts" data-tab-content>
                  <div class="row d-flex flex-wrap">
                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 3) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>
              </div>
              </div>


                <div id="pants" data-tab-content>
                  <div class="row d-flex flex-wrap">
                    
                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 4) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>
                  </div>
                </div>
                <div id="hoodie" data-tab-content>
                  <div class="row d-flex flex-wrap">

                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 5) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>

                  </div>
                </div>

                <div id="suits" data-tab-content>
                  <div class="row d-flex flex-wrap">
                    
                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 6) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>                  


                  </div>
                </div>
                <div id="jackets" data-tab-content>
                  <div class="row d-flex flex-wrap">
                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 7) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>                  


                    
                  </div>
                </div>
                <div id="accessories" data-tab-content>
                  <div class="row d-flex flex-wrap">
                  
                  <?php
        // Include database connection file

        // Get products from the database
        $products = getProducts();

        // Display products
        foreach ($products as $product) {
          $productId = htmlspecialchars($product['id']);
            $categoryId = htmlspecialchars($product['category_id']);
            $productName = htmlspecialchars($product['name']);
            $productPrice = htmlspecialchars($product['price']);
            $productQuantity = htmlspecialchars($product['quantity']);
            $productImageUrl = htmlspecialchars($product['imageurl']);
            if ($categoryId == 8) {

            echo '<div class="product-item col-lg-4 col-md-6 col-sm-6">';
            echo '  <div class="image-holder">';
            echo '    <img src="images/' . $productImageUrl . '" alt="Product Image" class="product-image">';
            echo '  </div>';
            echo '  <div class="cart-concern">';
            echo '    <div class="cart-button d-flex justify-content-between align-items-center">';
            
            if ($productQuantity == 0) {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Sold Out</button>';
            } else {
                echo '      <button type="button" class="btn-wrap cart-link d-flex align-items-center">Add to Cart</button>';
            }
            
            echo '      <a href="product.php?id=' . $productId . '" class="view-btn tooltip d-flex">';
            echo '        <i class="icon icon-screen-full"></i>';
            echo '        <span class="tooltip-text">Quick view</span>';
            echo '      </a>';
            echo '      <button type="button" class="wishlist-btn" onclick="addToWishlist(' . $productId . ', \'' . $productImageUrl . '\')">';
            echo '        <i class="icon icon-heart"></i>';
            echo '      </button>';
            echo '    </div>';
            echo '  </div>';
            echo '  <div class="product-detail">';
            echo '    <h3 class="product-title">';
            echo '      <a href="product.php?id=' . $productId . '">' . $productName . '</a>';
            echo '    </h3>';
            echo '    <div class="item-price text-primary">';
            
            if ($productQuantity == 0) {
                echo '      Sold Out';
            } else {
                echo '      ' . $productPrice . '/-';
            }
            
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
      }
        ?>


                    </div>
              </div>
              </div>
             
            </div>
          </section>

          
        </div>        
      </div>      
    </div>

    <hr>
   

    <section id="instagram" class="padding-large">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Follow our instagram</h2>
        </div>
        <p>Our official Instagram account <a href="#">@Patakha_bazar</a>
        </p>
        <div class="row d-flex flex-wrap justify-content-between">
          <div class="col-lg-2 col-md-4 col-sm-6">
            <figure class="zoom-effect">
              <img src="images/insta-image1.jpg" alt="instagram" class="insta-image">
              <i class="icon icon-instagram"></i>
            </figure>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <figure class="zoom-effect">
              <img src="images/insta-image2.jpg" alt="instagram" class="insta-image">
              <i class="icon icon-instagram"></i>
            </figure>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <figure class="zoom-effect">
              <img src="images/insta-image3.jpg" alt="instagram" class="insta-image">
              <i class="icon icon-instagram"></i>
            </figure>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <figure class="zoom-effect">
              <img src="images/insta-image4.jpg" alt="instagram" class="insta-image">
              <i class="icon icon-instagram"></i>
            </figure>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <figure class="zoom-effect">
              <img src="images/insta-image5.jpg" alt="instagram" class="insta-image">
              <i class="icon icon-instagram"></i>
            </figure>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-6">
            <figure class="zoom-effect">
              <img src="images/insta-image6.jpg" alt="instagram" class="insta-image">
              <i class="icon icon-instagram"></i>
            </figure>
          </div>
        </div>          
      </div>
    </section>

    <section id="shipping-information">
      <hr>
      <div class="container">
        <div class="row d-flex flex-wrap align-items-center justify-content-between">
          <div class="col-md-3 col-sm-6">
            <div class="icon-box">
              <i class="icon icon-truck"></i>
              <h4 class="block-title">
                <strong>Free shipping</strong> Over 5000/-
              </h4>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="icon-box">
              <i class="icon icon-return"></i>
              <h4 class="block-title">
                <strong>Money back</strong> Return within 7 days
              </h4>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="icon-box">
              <i class="icon icon-tags1"></i>
              <h4 class="block-title">
                <strong>Buy 4 get 5th</strong> 50% off
              </h4>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="icon-box">
              <i class="icon icon-help_outline"></i>
              <h4 class="block-title">
                <strong>Any questions?</strong> experts are ready
              </h4>
            </div>
          </div>
        </div>
      </div>
      <hr>
    </section>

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
    <script>

document.addEventListener('DOMContentLoaded', function() {
    // Function to activate a specific tab
    function activateTab(tabId) {
        // Remove 'active' class from all tabs
        document.querySelectorAll('.tabs li').forEach(tab => {
            tab.classList.remove('active');
        });

        // Add 'active' class to the specified tab
        const targetTab = document.querySelector(`.tabs li[data-tab-target="#${tabId}"]`);
        if (targetTab) {
            targetTab.classList.add('active');

            // Show corresponding tab content
            const tabContents = document.querySelectorAll('.tab-content > div[data-tab-content]');
            tabContents.forEach(content => {
                if (content.id === tabId || tabId === 'all') {
                    content.classList.add('active'); // Show the selected tab content
                    showTabItems(content.id); // Show items for the selected tab
                } else {
                    content.classList.remove('active'); // Hide other tab contents
                }
            });
        }
    }

    // Function to show items of the selected tab and hide others
    function showTabItems(tabId) {
        const allProducts = document.querySelectorAll('.product-item');
        allProducts.forEach(product => {
            const productTab = product.closest('.tab-content > div').id;
            if (tabId === 'all' || productTab === tabId) {
                product.style.display = 'block'; // Show products of the selected tab or 'All'
            } else {
                product.style.display = 'none'; // Hide products of other tabs
            }
        });
    }

    // Handle tab clicks
    document.querySelectorAll('.tabs li').forEach(tab => {
        tab.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab-target').substring(1);
            activateTab(tabId);
        });
    });

    // Check URL parameters for 'tab' parameter
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');

    // Activate the specified tab if provided in URL, default to 'all' if no tab specified
    activateTab(activeTab || 'alll');

    // Scroll to the specified section indicated by URL hash
    const urlHash = window.location.hash;
    if (urlHash) {
        const sectionId = urlHash.substring(1); // Remove the '#' character
        const section = document.getElementById(sectionId);
        if (section) {
            // Scroll to the section's top position
            section.scrollIntoView({ behavior: 'smooth' });
        }
    }
});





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


	// Check if signal parameter exists in the URL and display message accordingly
	window.onload = function() {
		var urlParams = new URLSearchParams(window.location.search);
		var signal = urlParams.get('signal');
	if (signal === 'review_not_submitted') {
			alert('Email does not exist');        
		}
	};
</script>
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>