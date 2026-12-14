<?php
// Database Connection
$servername = "localhost"; // Your server name
$username = "root"; // Your MySQL username
$password = "Thet123_"; // Your MySQL password
$dbname = "Used_Product_MarketPlace"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and get the form data
    $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : ''; // Assuming you pass user_id in the form
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $message = isset($_POST['message']) ? $_POST['message'] : '';

    // Validate form data
    if (empty($email) || empty($message)) {
        echo "Both email and message fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
    } else {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO messages (user_id, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $email, $message); // 'i' for integer, 's' for string

        // Execute the statement
        if ($stmt->execute()) {
            echo "Thank you for your message!";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement and connection
        $stmt->close();
    }
}

// Close the connection
$conn->close();
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="x-icon" href="https://images.app.goo.gl/GFXWwNuyNqTcKkSU7">
        <title>Second Mart</title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
      

        <link rel="stylesheet" href="contact.css">
      <!-------------------------Font Awesome Icons --------------->  
  <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>
  <!----------x---------------Font Awesome Icons --------x------->

  <!----------x---------------Google font --------x------->
      <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alkatra&family=Berkshire+Swash&family=Comic+Neue:wght@700&family=Gentium+Book+Plus:wght@400;700&family=Lato:ital,wght@0,400;0,700;0,900;1,700&family=Lexend+Deca:wght@500&family=Lexend:wght@500&family=Montserrat:wght@500&family=Open+Sans:wght@500;800&family=Roboto:wght@100;400&family=Sue+Ellen+Francisco&family=Work+Sans:wght@400;700;900&display=swap" rel="stylesheet">
      
      <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900;&display:swap">
       <!----------x---------------Google font --------x----------------->
 
    </head>

    <body>

      <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Hand</h3>
        </div>
        <div>
            <ul id="navbar">
                <li><a href="index.html" ><i class="fas fa-home fa-2x"></i> Home</a></li>
                <li><a href="shop.html" id="shop-link"><i class="fas fa-store fa-2x"></i> Shop</a></li>
                <li><a href="profile.html" id="profile-link"><i class="fas fa-user fa-2x"></i> Profile</a></li>
                <li><a href="about.html" id="about-link"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
                <li><a href="contact.html" class="active"><i class="fas fa-envelope fa-2x"></i> Contact</a></li>
                <!-- <li id="cart-container">
                    <a href="cart.html" id="lg-bag"><i class="fas fa-cart-shopping fa-2x"></i></a>
                    <span class="quantity">0</span>
                </li> -->
                <li><a href="login.html"><i class="fas fa-sign-in-alt fa-2x"></i> Login</a></li>
            </ul>
        </div>
    </section>

    <form action="contact_form.php" method="POST">
    <!-- Contact Email -->
    <input type="email" name="email" placeholder="Your email" required />

    <!-- Message Textarea -->
    <textarea name="message" placeholder="Your message" required></textarea>

    <!-- Hidden User ID Field (assuming you have it from session or login) -->
    <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" />

    <!-- Send Button -->
    <button type="submit">
        <div>Send
            <i class="fa fa-arrow-right"></i>
        </div>
    </button>
</form>

            

          <footer class="section-p1">
  
            <div class="col">
            <!-- <a href="#"><img class="logo" src="https://i.postimg.cc/x8ncvFjr/logo.png"></a> -->
                 <div class="logo">
                    <img src="logo.jpg" alt="Logo"> <!-- Placeholder for logo image -->
                    <h4><span>Second </span>Hand</h4>
                </div>
                <h4>Contact</h4><b></b>
                 <p><strong>Address:<strong>No15, KanPhyar Road,Myeik</p>
                <p><strong>Phone:</strong>+95 6847 19860, +95 7580 89479</p>
                <p><strong>Hours:</strong>9:00AM - 4:00PM, Mon - Sat</p>
                   <div class="follow">
                     <h4>Follow Us</h4>
                     <div class="icon">
                       <i class="fab fa-facebook-f"></i>
                       <i class="fab fa-instagram"></i>
                       <i class="fab fa-twitter"></i>
                       <i class="fab fa-youtube"></i>
                       <i class="fab fa-pinterest-p"></i>
                        </div>
                   </div>
                   </div>
                  
                <div class="sec">   
                <div class="col">
                  <h4>About</h4>
                  <a href="#">About Us</a>
                  <a href="#">Delivery Information</a>
                  <a href="#">Privacy Policy</a>
                  <a href="#">Terms and Condition</a>
                  <a href="#">Contact Us</a>
               </div>
                
                <div class="col">
                  <h4>My Account</h4>
                  <a href="#">Sign In</a>
                  <a href="#">View Cart</a>
                  <a href="#">My Account</a>
                  <a href="#">My Wishlist</a>
                  <a href="#">Track my Order</a>
                  <a href="#">Help</a>
                    
                </div>
                
                <div class="col install">
                  <h4>Install App</h4>
                  <p>From App Store or Google Play</p>
             
                  <!-- <div class="row">
                  <img src="https://i.postimg.cc/Y2s5mLdR/app.jpg" alt="">
                  <img src="https://i.postimg.cc/7YvyWTS6/play.jpg" alt="">
                </div> -->
                <p>Secured Payment Gateways</p>
                <img src="pay.jpg" alt="">
                   </div>
              </div>
              
              <div class="coypright">
                  <p> © 2025 Computer Students Own Creation </p>
                </div>
              
             </footer>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
       
    
    <script></script>
        </body>
    
    </html>