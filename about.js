const cardImages = document.querySelectorAll(".card-image");
const cardTitles = document.querySelectorAll(".card-title");
const cardDescriptions = document.querySelectorAll(".card-description");
const cardMediaIcons = document.querySelectorAll(".card-mediaIcons a");
const cardImgs = document.querySelectorAll(".card-image img");
const cardTitleSpans = document.querySelectorAll(".card-title span");
const cardDescSpans = document.querySelectorAll(".card-description span");
const mediaIcons = document.querySelectorAll(".card-mediaIcons a i");

const renderCard = () => {
  //Remove the skeleton loading effect
  cardImages.forEach((cardImage) => {
    cardImage.classList.remove("loading");
  });
  cardTitles.forEach((cardTitle) => {
    cardTitle.classList.remove("loading");
  });
  cardDescriptions.forEach((cardDescription) => {
    cardDescription.classList.remove("loading");
  });
  cardMediaIcons.forEach((cardMediaIcon) => {
    cardMediaIcon.classList.remove("loading");
  });

  //Show the hidden html elements
  cardImgs.forEach((cardImg) => {
    cardImg.style.visibility = "visible";
  });
  cardTitleSpans.forEach((cardTitleSpan) => {
    cardTitleSpan.style.visibility = "visible";
  });
  cardDescSpans.forEach((cardDescSpan) => {
    cardDescSpan.style.visibility = "visible";
  });
  mediaIcons.forEach((mediaIcon) => {
    mediaIcon.style.visibility = "visible";
  });
}

//Execute renderCard on setTimeout
setTimeout(() => {
  renderCard();
}, 1000);

//Execute renderCard after the page loaded
//window.addEventListener("load", () => {
  //renderCard();
//});
// Check if the user is logged in (you can replace this with a real login check)
const isLoggedIn = false; // Change this to true if the user is logged in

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

  