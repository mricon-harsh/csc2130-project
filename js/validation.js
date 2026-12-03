// js/validation.js
// Checks the registration form BEFORE it is sent to the server.
// (PHP checks again on the server, because JavaScript can be bypassed.)

var registerForm = document.getElementById("register-form");
var errorBox = document.getElementById("js-errors");

if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        var name = document.getElementById("full_name").value.trim();
        var password = document.getElementById("password").value;
        var confirmPassword = document.getElementById("confirm_password").value;

        var errors = [];

        if (name === "") {
            errors.push("Full name is required.");
        }
        if (password.length < 6) {
            errors.push("Password must be at least 6 characters.");
        }
        if (password !== confirmPassword) {
            errors.push("Passwords do not match.");
        }

        if (errors.length > 0) {
            event.preventDefault();   // do not send the form
            errorBox.innerHTML = '<div class="alert alert-error">' + errors.join("<br>") + "</div>";
        }
    });
}
