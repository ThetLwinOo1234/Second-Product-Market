const emailField = document.getElementById('email');
const passwordField = document.getElementById('password');
const loginButton = document.getElementById('login-btn');

emailField.addEventListener('input', checkFormValidity);
passwordField.addEventListener('input', checkFormValidity);

function checkFormValidity() {
    loginButton.disabled = !(emailField.value.trim() !== "" && passwordField.value.trim() !== "");
}

function togglePassword(id) {
    const input = document.getElementById(id);
    const eyeIcon = document.querySelector('.toggle-password i');
    
    // Toggle the type of the password field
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

// Hide the error message after 5 seconds
setTimeout(function() {
    const errorMessage = document.getElementById('error-message');
    if (errorMessage) {
        errorMessage.style.display = 'none';
    }
}, 5000);


// Check login credentials and redirect if correct
loginButton.addEventListener('click', function (e) {
    e.preventDefault(); // Prevent form submission
    
    const email = emailField.value.trim();
    const password = passwordField.value.trim();
    
    // Check if the email and password match the admin credentials
    if (email === 'admin@gmail.com' && password === '12344667') {
        // Redirect to the admin page
        window.location.href = 'admin.html';  // Change this to your actual admin page URL
    } else {
        // If the credentials are incorrect, show an error message (optional)
        const errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            errorMessage.textContent = 'Incorrect email or password.';
            errorMessage.style.display = 'block';
        }
    }
});
