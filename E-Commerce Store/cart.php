<?php session_start();?>
<div class="card">
    <div class="row">
        <link rel="stylesheet" type="text/css" media="all" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" media="all" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="style1.css">
   <div class="col-md-8 cart">
            <div class="title">
                <div class="row">
                    <div class="col"><h4><b>Shopping Cart</b></h4></div>
                   
                </div>
            </div>   
             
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
?>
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
                $sql = "SELECT w.productid, p.name, p.price, p.imageurl ,p.link
                FROM cart w
                INNER JOIN products p ON w.productid = p.id
                WHERE w.useremail = '$userEmail'
                GROUP BY w.productid";
        
        $result = $conn->query($sql);
        $count=0;
        $totalproduct=0;
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                $count++;
                $productId = $row['productid'];
                $productName = htmlspecialchars($row['name']);
                $productPrice = htmlspecialchars($row['price']);
                $productImage = htmlspecialchars($row['imageurl']);
                $productLink = htmlspecialchars($row['link']);
                
           echo' <div class="row border-top border-bottom">';
           echo' <div class="row main align-items-center">';
           echo'<div class="col-2"><img class="img-fluid" src="images/' . $productImage . '"></div>';
           echo'    <div class="col">';
           echo'       <div class="row">'. $productName .'</div>';
           echo'      </div>';
           echo'       <div class="col">   ';
          
           
           echo'     </div>';
            echo '    <div class="col">'. $productPrice.' </div>';
   
          echo '<button class="close" onclick="removefromcart(' . $productId . ', \'' . $productImage . '\')">&#10005;</button>';
            echo '    </div>';
            echo '     </div>';
            $totalproduct=$totalproduct+$productPrice;
            }
        }
        else
        {
            echo "Thanks For Shoping!!";
        }
        echo '    <div class="back-to-shop"><a href="shop.php">&leftarrow;</a><span class="text-muted">Back to shop</span></div>';
        echo '  </div>';
        echo '   <div class="col-md-4 summary">';
        echo '   <div><h5><b>Summary</b></h5></div>';
        echo '  <hr>';
        echo '  <div class="row">';
        echo '      <div class="col" style="padding-left:0;">ITEMS '.$count.'</div>';
        echo '      <div class="col text-right">'.$totalproduct.'</div>';
        echo '    </div>';
        if($totalproduct>=5000)
        {
            echo '   <form>';
            echo '    <p>SHIPPING</p>';
            echo '     <select><option class="text-muted">Free Delivery:)</option></select>';
            echo '    <p>Email</p>';
            echo ' <input id="code" type="text" placeholder="Email@example.com" name="email">';
            echo '    <p>GIVE CODE</p>';
      echo '    <input id="code" placeholder="Enter your code" name=discount>';
     echo ' <button type="submit" class="btn btn-primary" >CHECKOUT</button>';
      echo ' </form>';      
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
          
          $discount = $_POST['discount'];
          $sql = "select discount_cupon,discount_value from give_discount";
          $isdiscount = $conn->query($sql);
          while ($row = $isdiscount->fetch_assoc())
          {
              $disountValue = htmlspecialchars($row['discount_value']);
              $discountcode= htmlspecialchars($row['discount_cupon']);
              if($discount==$discountcode)
              {
                  $totalproduct-=$totalproduct*($disountValue/100);
              }
         
          }
      }
      echo '  <div class="row" style="border-top: 1px solid rgba(0,0,0,.1); padding: 2vh 0;">';
          
    
      echo ' </div>';
      $email = isset($_POST['email']) ? htmlspecialchars($conn->real_escape_string($_POST['email'])) : '';
 
      $sql_select = "SELECT id FROM users WHERE email='$email'";
$result = $conn->query($sql_select);  

$row = $result->fetch_assoc();
$user_id=-1;
if (isset($row['id'])) {
  $user_id = $row['id'];
}

if($user_id!=-1)
{
  $status="paid";
  $stmt = $conn->prepare("INSERT INTO payment (id, totalamount, status1) VALUES (?, ?, ?)");
  $stmt->bind_param("iis", $user_id, $totalproduct, $status);
  $stmt->execute();
}
  $sql_delete = "DELETE FROM cart WHERE useremail='$email'";
  $conn->query($sql_delete);
            echo ' </form>';
            echo '  <div class="row" style="border-top: 1px solid rgba(0,0,0,.1); padding: 2vh 0;">';
            echo '     <div class="col">TOTAL PRICE</div>';
            echo '    <div class="col text-right">'.$totalproduct.'</div>';
            echo ' </div>';
            echo ' <a href="thank-you.php" class="btn">Continue Shopping!</a>';
            
            echo '   </div>';
            echo ' </div>';
            
            echo '</div>';
        }
        else{
        echo '   <form method=post>';
        echo '    <p>SHIPPING</p>';
        echo '     <select><option class="text-muted">standard shipping 1500</option></select>';
              $totalproduct+=1500;
              echo '    <p>Email</p>';
              echo ' <input id="code" type="text" placeholder="Email@example.com" name="email">';
              echo '    <p>GIVE CODE</p>';
        echo '    <input id="code" placeholder="Enter your code" name=discount>';
       echo ' <button type="submit" class="btn btn-primary" >CHECKOUT</button>';
        echo ' </form>';      
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $discount = $_POST['discount'];
            $sql = "select discount_cupon,discount_value from give_discount";
            $isdiscount = $conn->query($sql);
            while ($row = $isdiscount->fetch_assoc())
            {
                $disountValue = htmlspecialchars($row['discount_value']);
                $discountcode= htmlspecialchars($row['discount_cupon']);
                if($discount==$discountcode)
                {
                    $totalproduct-=$totalproduct*($disountValue/100);
                }
           
            }
        }
        echo '  <div class="row" style="border-top: 1px solid rgba(0,0,0,.1); padding: 2vh 0;">';
            
        echo '     <div class="col">TOTAL PRICE</div>';
        echo '    <div class="col text-right">'.$totalproduct.'</div>';    
        echo ' </div>';
        $email = isset($_POST['email']) ? htmlspecialchars($conn->real_escape_string($_POST['email'])) : '';
   
        $sql_select = "SELECT id FROM users WHERE email='$email'";
$result = $conn->query($sql_select);  

$row = $result->fetch_assoc();
$user_id=-1;
if (isset($row['id'])) {
    $user_id = $row['id'];
}
  
if($user_id!=-1)
{
    $status="paid";
    $stmt = $conn->prepare("INSERT INTO payment (id, totalamount, status1) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $totalproduct, $status);
    $stmt->execute();
}

    $sql_delete = "DELETE FROM cart WHERE useremail='$email'";
    $conn->query($sql_delete);
   
        echo '        <a href="thank-you.php"><span class="btn">Continue Shoping!</span></a>';
      
        echo '   </div>';
        echo ' </div>';
        
        echo '</div>';
        }
       
    }

  ?>
  <script src="js/modernizr.js"></script>
    <script>
    
    function removefromcart(productId, imageUrl) {
    // Prepare the request data object
    const requestData = {
        productId: productId
    };

    // Send an AJAX POST request to remove_from_wishlist.php
    fetch('removefromcart.php', {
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
        console.error('Error removing product from cart:', error);
        alert('Failed to remove product from cart. Please try again.');
    });
}
</script>
  
      