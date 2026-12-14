// Check if the user is logged in (you can replace this with a real login check)
let isLoggedIn = false; // Set to true if the user is logged in, false otherwise

// Get all the view buttons
const viewButtons = document.querySelectorAll('.view-btn');

// Add event listener to each view button
viewButtons.forEach(button => {
    button.addEventListener('click', function(event) {
        // If the user is not logged in, show an alert and prevent the default link behavior
        if (!isLoggedIn) {
            event.preventDefault(); // Prevent navigation to 'shop.php'
            alert('You need to first login!');
        }
    });
});


// Change this to true if the user is logged in

// Function to handle clicks on restricted pages
function checkLogin(event, link) {
    if (!isLoggedIn) {
        event.preventDefault(); // Prevent the default navigation
        alert("You need to login first!");
    } else {
        window.location.href = link; // Allow navigation if logged in
    }
}

// Add event listeners for restricted links
document.getElementById("shop-link").addEventListener("click", function(event) {
    checkLogin(event, "shop.html");
});

document.getElementById("profile-link").addEventListener("click", function(event) {
    checkLogin(event, "profile.html");
});



document.getElementById("contact-link").addEventListener("click", function(event) {
    checkLogin(event, "contact.html"); // Ensure 'contact.html' is part of the restricted pages
});
