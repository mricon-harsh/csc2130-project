// js/main.js
// JavaScript used on EVERY page.

// 1. Open and close the menu on small screens (phones)
var menuButton = document.getElementById("menu-button");
var mainNav = document.getElementById("main-nav");

if (menuButton) {
    menuButton.addEventListener("click", function () {
        mainNav.classList.toggle("open");   // adds or removes the class "open"
    });
}

// 2. Hide the green/red message box after 5 seconds
var alertBox = document.querySelector(".alert");

if (alertBox) {
    setTimeout(function () {
        alertBox.style.display = "none";
    }, 5000);
}

// 3. Ask "Are you sure?" before forms that have the class "confirm-form"
//    The question comes from the form's data-message attribute.
var confirmForms = document.querySelectorAll(".confirm-form");

confirmForms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
        var question = form.getAttribute("data-message");
        if (!confirm(question)) {
            event.preventDefault();   // stop the form from being sent
        }
    });
});
