// JavaScript client-side validation for Donor, Seeker and Admin registration.
let form = document.getElementById("regForm");

form.addEventListener("submit", function (event) {
    let value = function (id) {
        let field = document.getElementById(id);
        return field ? field.value.trim() : "";
    };

    let errors = [];
    let role = document.querySelector("h2").innerText.replace(" Registration", "");

    // Common validation rules: collect every error instead of stopping at the first one.
    if (value("name") == "") {
        errors.push("Name cannot be empty.");
    } else if (!/^[a-zA-Z .]+$/.test(value("name"))) {
        errors.push("Name should contain only letters.");
    }

    if (value("email") == "") {
        errors.push("Email cannot be empty.");
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value("email"))) {
        errors.push("Enter a valid email address.");
    }

    if (value("phone") == "") {
        errors.push("Phone number cannot be empty.");
    } else if (!/^01[3-9][0-9]{8}$/.test(value("phone"))) {
        errors.push("Enter a valid 11 digit Bangladeshi phone number.");
    }

    if (value("address") == "") {
        errors.push("Address cannot be empty.");
    }

    if (value("password") == "") {
        errors.push("Password cannot be empty.");
    } else if (value("password").length < 6 || !/[0-9]/.test(value("password"))) {
        errors.push("Password must contain at least 6 characters and one number.");
    }

    if (value("confirm") == "") {
        errors.push("Please confirm your password.");
    } else if (value("password") != value("confirm")) {
        errors.push("Passwords do not match.");
    }

    // Donor-specific validation
    if (role == "Donor") {
        if (value("blood_group") == "") errors.push("Select your blood group.");
        if (value("gender") == "") errors.push("Select your gender.");

        if (value("age") == "" || !/^[0-9]+$/.test(value("age")) ||
            Number(value("age")) < 18 || Number(value("age")) > 60) {
            errors.push("Donor age must be between 18 and 60.");
        }

        if (value("weight") == "" || !/^[0-9]+$/.test(value("weight")) ||
            Number(value("weight")) < 45) {
            errors.push("Donor weight must be at least 45 kg.");
        }

        if (value("last_donation") != "" && new Date(value("last_donation")) > new Date()) {
            errors.push("Last donation date cannot be in the future.");
        }
    }

    // Seeker-specific validation
    if (role == "Seeker") {
        if (value("patient_name") == "") {
            errors.push("Patient name cannot be empty.");
        } else if (!/^[a-zA-Z .]+$/.test(value("patient_name"))) {
            errors.push("Patient name should contain only letters.");
        }

        if (value("blood_group") == "") errors.push("Select the patient's blood group.");
        if (value("hospital") == "") errors.push("Hospital name cannot be empty.");
        if (value("relation") == "") errors.push("Select your relation with the patient.");

        if (value("emergency_phone") == "") {
            errors.push("Emergency phone cannot be empty.");
        } else if (!/^01[3-9][0-9]{8}$/.test(value("emergency_phone"))) {
            errors.push("Enter a valid emergency phone number.");
        }
    }

    // Admin-specific validation
    if (role == "Admin") {
        if (!/^[0-9]{4}$/.test(value("employee_id"))) {
            errors.push("Employee ID must contain exactly 4 digits.");
        }

        if (value("designation") == "") {
            errors.push("Designation cannot be empty.");
        } else if (!/^[a-zA-Z .]+$/.test(value("designation"))) {
            errors.push("Designation should contain only letters.");
        }

        if (value("office") == "") errors.push("Office name cannot be empty.");
        if (value("shift") == "") errors.push("Please select a work shift.");

        if (value("join_date") == "") {
            errors.push("Joining date is required.");
        } else if (new Date(value("join_date")) > new Date()) {
            errors.push("Joining date cannot be in the future.");
        }
    }

    let errorBox = document.getElementById("error");

    if (errors.length > 0) {
        event.preventDefault();
        errorBox.innerHTML = "<strong>Please fix the following errors:</strong><br>" + errors.join("<br>");
    } else {
        errorBox.innerHTML = "Registration information is valid. Submitting...";
    }
});

// Clear old messages while the user edits a field.
form.querySelectorAll("input, select").forEach(function (field) {
    field.addEventListener("input", function () {
        document.getElementById("error").innerHTML = "";
    });
    field.addEventListener("change", function () {
        document.getElementById("error").innerHTML = "";
    });
});
