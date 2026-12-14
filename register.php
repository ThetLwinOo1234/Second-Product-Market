<?php
// Establish database connection
session_start();
$con = mysqli_connect("localhost", "root", "Thet123_", "Used_Product_MarketPlace");  // Make sure the database name and credentials are correct

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle SignUp (Registration)
if (isset($_POST['signUp'])) {
    // Sanitize inputs to prevent SQL injection
    $user_name = mysqli_real_escape_string($con, $_POST['user_name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    if (empty($user_name) || empty($email) || empty($password)) {
        die("Error: All fields are required.");
    }

    // Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the query to insert user data into the database
    $qry = "INSERT INTO user (user_name, email, password) VALUES ('$user_name', '$email', '$hashedPassword')";

    // Execute the query and check if it was successful
    if (mysqli_query($con, $qry)) {
        // Redirect to login.php after successful signup
        header("Location: login.php");
        exit(); // Stop further script execution after redirect
    } else {
        echo "Error: " . mysqli_error($con);  // If there is an issue with the query, display error message
    }
}
?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="x-icon" href="https://images.app.goo.gl/GFXWwNuyNqTcKkSU7">
        <title>Second Mart</title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
      

        <link rel="stylesheet" href="register.css">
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
       <style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        background: rgb(110, 226, 247);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
        width: 350px;
        text-align: center;
        margin-top: 120px;
    }

    h2 {
        margin-bottom: 15px;
        font-weight: 600;
    }

    .input-group {
        position: relative;
        margin-bottom: 15px;
        text-align: left;
    }

    label {
        font-size: 14px;
        font-weight: 500;
        display: block;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    input:focus {
        border-color: #3d72b4;
        outline: none;
    }

    .toggle-password {
        position: absolute;
        right: 10px;
        top: 40px;
        cursor: pointer;
    }

    /* Password Strength & Error Messages */
    .error-message, #password-strength, #confirm-password-message {
        font-size: 12px;
        margin-top: 5px;
        font-weight: bold;
        display: block;
        text-align: left;
    }

    #password-strength {
        color: red;
    }

    .weak { color: red; }
    .medium { color: orange; }
    .strong { color: green; }

    .valid-check {
        color: green;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #3d72b4;
        border: none;
        color: white;
        font-size: 16px;
        font-weight: 500;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    button:disabled {
        background: rgb(7, 6, 6);
        cursor: not-allowed;
    }

    button:hover:enabled {
        background: #2b5876;
    }

    p {
        margin-top: 10px;
        font-size: 14px;
    }

    a {
        color: #3d72b4;
        text-decoration: none;
        font-weight: 500;
    }

    a:hover {
        text-decoration: underline;
    }

</style>

    <body>

    <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Hand</h3>
        </div>
        <div>
            <ul id="navbar">
                <li><a href="index1.html" ><i class="fas fa-home fa-2x"></i> Home</a></li>
                <li><a href="shop.html" id="shop-link"><i class="fas fa-store fa-2x"></i> Shop</a></li>
                <li><a href="about.html" ><i class="fas fa-info-circle fa-2x"></i> About</a></li>
                <li><a href="profile.html" id="profile-link"><i class="fas fa-user fa-2x"></i> Profile</a></li>
                <li><a href="login.php" class="active"><i class="fas fa-sign-in-alt fa-2x"></i> Login</a></li>
            </ul>
        </div>
    </section>




   
    <div class="container">
        <form action="register.php" method="post">
            <h2>Sign Up</h2>

            <div class="input-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="user_name" placeholder="Enter your full name" required>
                <small class="error-message"></small>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <small class="error-message"></small>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create a password" required>
                <span class="toggle-password" onclick="togglePassword('password')">
                    <i class="fas fa-eye"></i> <!-- Eye icon from FontAwesome -->
                </span>
                <small id="password-strength"></small>
            </div>
                
            <div class="input-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" placeholder="Re-enter your password" required>
                <small id="confirm-password-message"></small>
            </div>
            
            <button type="submit" id="signup-btn" value="Sign Up" name="signUp" disabled>Sign Up</button>

            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
    <script src="home.js"></script>
    <script>
        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('confirm-password');
        const strengthMessage = document.getElementById('password-strength');
        const confirmMessage = document.getElementById('confirm-password-message');
        const signupButton = document.getElementById('signup-btn');

        passwordField.addEventListener('input', () => {
            checkPasswordStrength();
            checkFormValidity();
        });

        confirmPasswordField.addEventListener('input', () => {
            checkPasswordMatch();
            checkFormValidity();
        });

        function checkPasswordStrength() {
            const password = passwordField.value;
            let strength = 0;

            if (password.length >= 8) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/\d/.test(password)) strength += 1;
            if (/[@$!%*?&]/.test(password)) strength += 1;

            if (strength === 1) {
                strengthMessage.textContent = "Weak";
                strengthMessage.className = "password-strength weak";
            } else if (strength === 2) {
                strengthMessage.textContent = "Medium";
                strengthMessage.className = "password-strength medium";
            } else if (strength >= 3) {
                strengthMessage.textContent = "Strong";
                strengthMessage.className = "password-strength strong";
            } else {
                strengthMessage.textContent = "";
            }
        }

        function checkPasswordMatch() {
            if (confirmPasswordField.value.length === 0) {
                confirmMessage.textContent = "";
                return;
            }

            if (passwordField.value === confirmPasswordField.value) {
                confirmMessage.textContent = "✅ Passwords match!";
                confirmMessage.classList.add("valid-check");
                confirmMessage.classList.remove("error-message");
            } else {
                confirmMessage.textContent = "❌ Passwords do not match!";
                confirmMessage.classList.add("error-message");
                confirmMessage.classList.remove("valid-check");
            }
        }

        function checkFormValidity() {
            const isPasswordStrong = strengthMessage.textContent === "Strong";
            const doPasswordsMatch = passwordField.value === confirmPasswordField.value && confirmPasswordField.value.length > 0;

            signupButton.disabled = !(isPasswordStrong && doPasswordsMatch);
        }

        function togglePassword(id) {
            const input = document.getElementById(id);
            const eyeIcon = document.querySelector('.toggle-password i');
            
            // Toggle the type of the password field
            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash"); // Change to eye-slash icon when showing password
            } else {
                input.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye"); // Change back to eye icon when hiding password
            }
        }

    </script>
</body>
</html>

