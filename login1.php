<?php   
session_start();

// Database connection
$con = mysqli_connect("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Error message initialization
$error_message = "";

// Handle the login request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Admin login checking (Admin table)
    $admin_stmt = $con->prepare("SELECT * FROM admin WHERE email = ?");
    $admin_stmt->bind_param("s", $email);
    $admin_stmt->execute();
    $admin_result = $admin_stmt->get_result();

    if ($admin_result->num_rows > 0) {
        $admin = $admin_result->fetch_assoc();

        // Check password (if hashed use password_verify, if plain just compare)
        if (password_verify($password, $admin['password'])) {
            // Start session and regenerate session ID to prevent session fixation
            session_regenerate_id();

            // Store admin data in session
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['admin_name'];
            $_SESSION['email'] = $admin['email'];

            // Redirect to the admin dashboard
            header("Location: admin.php");
            exit();
        } else {
            $error_message = "❌ Incorrect admin password!";
        }

    } else {
        // If not admin, check user login
        $user_stmt = $con->prepare("SELECT * FROM user WHERE email = ?");
        $user_stmt->bind_param("s", $email);
        $user_stmt->execute();
        $user_result = $user_stmt->get_result();

        if ($user_result->num_rows > 0) {
            $user = $user_result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // Start session and regenerate session ID
                session_regenerate_id();

                // Store user data in session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['user_img'] = $user['user_img']; // Changed from avatar to user_img
                $_SESSION['bio'] = $user['bio'];

                // Redirect to the user profile page
                header("Location: vp.php");
                exit();
            } else {
                $error_message = "❌ Incorrect user password!";
            }

        } else {
            $error_message = "❌ Account not found!";
        }

        $user_stmt->close();
    }

    $admin_stmt->close();
}

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second Mart</title>
    <link rel="stylesheet" href="login.css">
    <link rel="shortcut icon" type="x-icon" href="logo.jpg">
    <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>
</head>

<body>

    <!-- Navigation Bar -->
    <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Hand</h3>
        </div>
        <div>
            <ul id="navbar">
                <li><a href="index1.html"><i class="fas fa-home fa-2x"></i> Home</a></li>
                <li><a href="shop.html" id="shop-link"><i class="fas fa-store fa-2x"></i> Shop</a></li>
                <li><a href="profile.html" id="profile-link"><i class="fas fa-user fa-2x"></i> Profile</a></li>
                <li><a href="about.html" id="about-link"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
                <li><a href="contact.html" id="contact-link"><i class="fas fa-envelope fa-2x"></i> Message</a></li>
                <li><a href="login.php" class="active"><i class="fas fa-sign-in-alt fa-2x"></i> Login</a></li>
            </ul>
        </div>
    </section>

    <!-- Login Form -->
    <div class="container">
        <form id="loginForm" method="POST" action="login.php">
            <h2>Login</h2>

            <!-- Email Input -->
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <!-- Password Input -->
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <span class="toggle-password" onclick="togglePassword('password')">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <!-- Forgot Password Link -->
            <a href="forgot-password.html" class="forgot-password">Forgot Password?</a>

            <!-- Error Message -->
            <?php if (!empty($error_message)): ?>
                <div class="error-message" id="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Login Button -->
            <button type="submit" id="login-btn" disabled>Login</button>

            <p>Don't have an account? <a href="register.php">Sign Up</a></p>

            <!-- Social Login Buttons (Optional) -->
            <div class="social-login">
                <button type="button" class="social-btn google-btn">
                    <img src="https://img.icons8.com/color/48/000000/google-logo.png"/> Login with Google
                </button>

                <button type="button" class="social-btn facebook-btn">
                    <img src="https://img.icons8.com/color/48/000000/facebook.png"/> Login with Facebook
                </button>
            </div>
        </form>
    </div>

    <!-- Scripts -->
    <script>
        const isLoggedIn = false;

        function checkLogin(event, link) {
            if (!isLoggedIn) {
                event.preventDefault();
                alert("You need to login first!");
            } else {
                window.location.href = link;
            }
        }

        document.getElementById("shop-link").addEventListener("click", function(event) {
            checkLogin(event, "shop.html");
        });

        document.getElementById("profile-link").addEventListener("click", function(event) {
            checkLogin(event, "profile.html");
        });

        document.getElementById("contact-link").addEventListener("click", function(event) {
            checkLogin(event, "contact.html");
        });

        function togglePassword(id) {
            const input = document.getElementById(id);
            const eyeIcon = document.querySelector('.toggle-password i');

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }

        const emailField = document.getElementById('email');
        const passwordField = document.getElementById('password');
        const loginButton = document.getElementById('login-btn');

        emailField.addEventListener('input', checkFormValidity);
        passwordField.addEventListener('input', checkFormValidity);

        function checkFormValidity() {
            loginButton.disabled = !(emailField.value.trim() !== "" && passwordField.value.trim() !== "");
        }
    </script>

</body>
</html>