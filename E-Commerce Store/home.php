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
                <p style="color:white;">Let's talk! <strong >+92 3491713056</strong>
                </p>
              </div>
              <div class="col-md-4 shipping-purchase text-center">
                <p style="color:white;">Free shipping on a purchase value of 5000/- </p>
              </div>
              <div class="col-md-4 col-sm-12 user-items">
                <ul class="d-flex justify-content-end list-unstyled">
                  <li>
                    <a href="login.php">
                      <i class="icon icon-user"></i>
                    </a>
                  </li>
                  <li>
                    <a href="payment.php">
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
                <div style="  font-size: 20px; " class="navbar">

                  <div id="main-nav" class="stellarnav d-flex justify-content-end right">
                    <ul class="menu-list">

                      <li><a href="home.php" class="item-anchor" data-effect="home">home</a></li>


                      <li><a href="about.html" class="item-anchor" data-effect="About">About</a></li>


                          <li><a href="shop.php" class="item-anchor">Shop</a></li>
                         

                      <li class="menu-item has-sub">
                        <a href="#" class="item-anchor d-flex align-item-center" data-effect="Pages">Pages<i class="icon icon-chevron-down"></i></a>
                        <ul class="submenu">
                        <li><a href="account.html" class="item-anchor">Account</a></li>
                          <li><a href="payment.php" class="item-anchor">Cart</a></li>
                          <li><a href="wishlist.php" class="item-anchor">Wishlist</a></li>
                          <li><a href="thank-you.html" class="item-anchor">Thankyou</a></li>
                        </ul>
                      </li>

                      <li><a href="contact.html" class="item-anchor" data-effect="Contact">Contact</a></li>


                      <li>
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

    <section id="billboard" class="overflow-hidden">

      <button class="button-prev">
        <i class="icon icon-chevron-left"></i>
      </button>
      <button class="button-next">
        <i class="icon icon-chevron-right"></i>
      </button>
      <div class="swiper main-swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide" style="background-image: url('images/formal.jpg');background-repeat: no-repeat;background-size: cover;background-position: center;">
            <div class="banner-content">
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <h2  class="banner-title">Formal Collection</h2>
                    <p style="color:black;">Experience the epitome of luxury with premium fabrics, meticulous craftsmanship, and attention to detail.</p>
                    <div class="btn-wrap">
                      <a href="shop.php?tab=suits" class="btn btn-light btn-medium d-flex align-items-center" tabindex="0">Shop it now <i class="icon icon-arrow-io"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide" style="background-image: url('images/banner2.jpg');background-repeat: no-repeat;background-size: cover;background-position: center;">
            <div class="banner-content">
              <div class="container">
                <div class="row">
                  <div class="col-md-6">
                    <h2 class="banner-title">Casual Collection</h2>
                    <p>Discover comfort and style intertwined in every piece of our casual collection.
                    </p>
                    <div class="btn-wrap">
                      <a href="shop.php" class="btn btn-light btn-light-arrow btn-medium d-flex align-items-center" tabindex="0">Shop it now <i class="icon icon-arrow-io"></i>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="featured-products" class="product-store padding-large">
      <div class="container">
        <div class="section-header d-flex flex-wrap align-items-center justify-content-between">
          <h2 class="section-title">Featured Products</h2>            
          <div class="btn-wrap">
            <a href="shop.php#selling-products" class="d-flex align-items-center">View all products <i class="icon icon icon-arrow-io"></i></a>
          </div>            
        </div>
        <div class="swiper product-swiper overflow-hidden">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="product-item">

              <div class="image-holder">
                        <img src="images/jacket.jpeg" alt="Books" class="product-image">
                      </div>
                      <div class="cart-concern">
                        <div class="cart-button d-flex justify-content-between align-items-center">
                          <button type="button" class="btn-wrap cart-link d-flex align-items-center">add to cart <i class="icon icon-arrow-io"></i>
                          </button>
                          <button type="button" class="view-btn tooltip
                              d-flex">
                            <i class="icon icon-screen-full"></i>
                            <span class="tooltip-text">Quick view</span>
                          </button>
                          <button type="button" class="wishlist-btn">
                            <i class="icon icon-heart"></i>
                          </button>
                        </div>
                      </div>
                      <div class="product-detail">
                        <h3 class="product-title">
                          <a href="product.php?id=17">Mens Tailored Jacket</a>
                        </h3>
                        <div class="item-price text-primary">6500/-</div>
                      </div>
                    </div> 
              </div>
            
            <div class="swiper-slide">
              <div class="product-item">

                <div class="image-holder">
                  <img src="images/classic.jpg" alt="Books" class="product-image">
                </div>
                
                <div class="product-detail">
                  <h3 class="product-title">
                    <a href="product.php?id=2">Classic White Sneakers</a>
                  </h3>
                  <div class="item-price text-primary">3000/-</div>
                </div>


               
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-item">
              <div class="image-holder">
                        <img src="images/croptop.jpeg" alt="Books" class="product-image">
                      </div>
                    
                      <div class="product-detail">
                        <h3 class="product-title">
                          <a href="product.php?id=7">Womens Tie-Dye Crop Top</a>
                        </h3>
                        <div class="item-price text-primary">6000/-</div>
                      </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="product-item">
              <div class="image-holder">
                        <img src="images/oversize.jpeg" alt="Books" class="product-image">
                      </div>
                     
                      <div class="product-detail">
                        <h3 class="product-title">
                          <a href="product.php?id=12">Womens Oversized Hoodie</a>
                        </h3>
                        <div class="item-price text-primary">4000/-</div>
                      </div>
              </div>
            </div>


            <div class="swiper-slide">
              <div class="product-item">
              <div class="image-holder">
                        <img src="images/watch.jpeg" alt="Books" class="product-image">
                      </div>
                      
                      <div class="product-detail">
                        <h3 class="product-title">
                          <a href="product.php?id=20">Mens Stainless Steel Watch</a>
                        </h3>
                        <div class="item-price text-primary">14000/-</div>
                      </div>
              </div>
            </div>

            

          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </section>

    <section id="latest-collection">
      <div class="container">
        <div class="product-collection row">
          <div class="col-lg-7 col-md-12 left-content">
            <div class="collection-item">
              <div class="products-thumb">
                <img src="images/collection-item1.jpg" alt="collection item" class="large-image image-rounded">
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 product-entry">
                <div class="categories">casual collection</div>
                <h3 class="item-title">street wear.</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Dignissim massa diam elementum.</p>
                <div class="btn-wrap">
                  <a href="shop.php" class="d-flex align-items-center">shop collection <i class="icon icon-arrow-io"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-5 col-md-12 right-content flex-wrap">
            <div class="collection-item top-item">
              <div class="products-thumb">
                <img src="images/collection-item2.jpg" alt="collection item" class="small-image image-rounded">
              </div>
              <div class="col-md-6 product-entry">
                <div class="categories">Basic Collection</div>
                <h3 class="item-title">Basic shoes.</h3>
                <div class="btn-wrap">
                  <a href="shop.php?tab=shoes" class="d-flex align-items-center">shop collection <i class="icon icon-arrow-io"></i>
                  </a>
                </div>
              </div>
            </div>
            <div class="collection-item bottom-item">
              <div class="products-thumb">
                <img src="images/collection-item3.jpg" alt="collection item" class="small-image image-rounded">
              </div>
              <div class="col-md-6 product-entry">
                <div class="categories">Best Selling Product</div>
                <h3 class="item-title">woolen hat.</h3>
                <div class="btn-wrap">
                  <a href="shop.php?tab=accessories" class="d-flex align-items-center">shop collection <i class="icon icon-arrow-io"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="subscribe" class="padding-large">
      <div class="container">
          <div class="row">
              <div class="block-text col-md-6">
                  <div class="section-header">
                      <h2 class="section-title">Get 25% off Discount Coupons</h2>
                  </div>
                  <p>Subscribe to receive a 25% discount coupon! Enter your email address below to stay updated with our latest offers and promotions.</p>
              </div>
              <div class="subscribe-content col-md-6">
                  <form action="give_discount.php" method="post" id="form" class="d-flex justify-content-between">
                      <input type="text" name="email" placeholder="Enter your email address here">
                      <button class="btn btn-dark">Subscribe Now</button>
                  </form>
              </div>
          </div>
      </div>
  </section>
  

    

   

    <section class="shoppify-section-banner">
      <div class="container">
        <div class="product-collection">
          <div class="left-content collection-item">
            <div class="products-thumb">
              <img src="images/model.jpg" alt="collection item" class="large-image image-rounded">
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 product-entry">
              <div class="categories">Denim collection</div>
              <h3 class="item-title">The casual selection.</h3>
              <p>Vel non viverra ligula odio ornare turpis mauris. Odio aliquam, tincidunt ut vitae elit risus. Tempor egestas condimentum et ac rutrum dui, odio.</p>
              <div class="btn-wrap">
                <a href="shop.php?tab=jackets" class="d-flex align-items-center">shop collection <i class="icon icon-arrow-io"></i>
                </a>
              </div>
            </div>
          </div>
        </div>        
      </div>
    </section>

    <section id="quotation" class="align-center padding-large">
      <div class="inner-content">
        <h2 class="section-title divider">Quote of the day</h2>
        <blockquote>
          <q>It's true, I don't like the whole cutoff-shorts-and-T-shirt look, but I think you can look fantastic in casual clothes.</q>
          <div class="author-name">- Dr. Seuss</div>
        </blockquote>
      </div>
    </section>

   <hr>

    <section id="instagram" class="padding-large">
      <div class="container">
        <div class="section-header">
          <h2 class="section-title">Follow our instagram</h2>
        </div>
        <p>Our official Instagram account <a href="#">@Patakha_bzar</a>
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
                <strong>Free shipping</strong> Over $200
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
 
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/plugins.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>