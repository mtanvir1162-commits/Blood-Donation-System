// JavaScript validation for Login Form
let loginForm = document.getElementById("loginForm");

loginForm.addEventListener("submit", function (event) {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let role = document.getElementById("role").value;
    let message = "";

    if (email == "") {
        message = "Email field cannot be empty.";
    } else if (!/^[^\s@]+@[^\s@]+\\.[^\s@]+$/.test(email)) {
        message = "Enter a valid email address.";
    } else if (password == "") {
        message = "Password field cannot be empty.";
    } else if (password.length < 6) {
        message = "Password must contain at least 6 characters.";
    } else if (role == "") {
        message = "Please select a user category.";
    }

    if (message != "") {
        event.preventDefault();
        document.getElementById("error").innerHTML = message;
    } else {
        document.getElementById("error").innerHTML = "";
    }
});

// Clear the old error when the user changes a field.
document.querySelectorAll("#loginForm input, #loginForm select").forEach(function (field) {
    field.addEventListener("change", function () {
        document.getElementById("error").innerHTML = "";
    });
});
