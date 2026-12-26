<?php
include "../model/db.php";

$role = $_GET["role"] ?? "Donor";
if (!in_array($role, ["Admin", "Donor", "Seeker"])) {
    $role = "Donor";
}

$errors = [];
$error = "";

$extra = [
    "Donor" => ["blood_group", "gender", "age", "weight", "last_donation"],
    "Seeker" => ["blood_group"],
    "Admin" => ["employee_id", "designation", "office", "shift", "join_date"]
];

if (isset($_POST["submit"])) {
    $fields = array_merge(["name", "email", "phone", "address"], $extra[$role]);

    $data = [];
    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
    }

    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    // Common validation: collect all errors.
    if ($data["name"] == "") {
        $errors[] = "Name cannot be empty.";
    } elseif (!preg_match("/^[a-zA-Z .]+$/", $data["name"])) {
        $errors[] = "Name should contain only letters.";
    }

    if ($data["email"] == "") {
        $errors[] = "Email cannot be empty.";
    } elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if ($data["phone"] == "") {
        $errors[] = "Phone number cannot be empty.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $data["phone"])) {
        $errors[] = "Enter a valid 11 digit phone number.";
    }

    if ($data["address"] == "") {
        $errors[] = "Address cannot be empty.";
    }

    if ($password == "") {
        $errors[] = "Password cannot be empty.";
    } elseif (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) {
        $errors[] = "Password must contain at least 6 characters and one number.";
    }

    if ($confirm == "") {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Donor-specific validation.
    if ($role == "Donor") {
        if (!in_array($data["blood_group"], ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"])) {
            $errors[] = "Select a valid blood group.";
        }
        if (!in_array($data["gender"], ["Male", "Female"])) {
            $errors[] = "Select a valid gender.";
        }
        if (!ctype_digit($data["age"]) || (int)$data["age"] < 18 || (int)$data["age"] > 60) {
            $errors[] = "Age must be between 18 and 60.";
        }
        if (!ctype_digit($data["weight"]) || (int)$data["weight"] < 45) {
            $errors[] = "Weight must be at least 45 kg.";
        }
        if ($data["last_donation"] != "" && $data["last_donation"] > date("Y-m-d")) {
            $errors[] = "Last donation date cannot be in the future.";
        }
    }

    // Seeker-specific validation.
    if ($role == "Seeker") {
        if ($data["patient_name"] == "") {
            $errors[] = "Patient name cannot be empty.";
        } elseif (!preg_match("/^[a-zA-Z .]+$/", $data["patient_name"])) {
            $errors[] = "Patient name should contain only letters.";
        }

        if (!in_array($data["blood_group"], ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"])) {
            $errors[] = "Select a valid blood group.";
        }
        if ($data["hospital"] == "") {
            $errors[] = "Hospital name cannot be empty.";
        }
        if (!in_array($data["relation"], ["Self", "Family", "Friend"])) {
            $errors[] = "Select a valid relation.";
        }
        if (!preg_match("/^01[3-9][0-9]{8}$/", $data["emergency_phone"])) {
            $errors[] = "Enter a valid emergency phone number.";
        }
    }

    // Admin-specific validation.
    if ($role == "Admin") {
        if (!preg_match("/^[0-9]{4}$/", $data["employee_id"])) {
            $errors[] = "Employee ID must contain exactly 4 digits.";
        }
        if ($data["designation"] == "") {
            $errors[] = "Designation cannot be empty.";
        } elseif (!preg_match("/^[a-zA-Z .]+$/", $data["designation"])) {
            $errors[] = "Designation should contain only letters.";
        }
        if ($data["office"] == "") {
            $errors[] = "Office name cannot be empty.";
        }
        if (!in_array($data["shift"], ["Day", "Night"])) {
            $errors[] = "Please select a valid work shift.";
        }
        if ($data["join_date"] == "") {
            $errors[] = "Joining date is required.";
        } elseif ($data["join_date"] > date("Y-m-d")) {
            $errors[] = "Joining date cannot be in the future.";
        }
    }

    // Check duplicate email only when the other fields are valid.
    if (count($errors) == 0) {
        $mydb = new mydb();

        if ($mydb->getUserByEmail($data["email"])) {
            $errors[] = "Email already registered.";
        } else {
            if (isset($data["last_donation"]) && $data["last_donation"] == "") {
                $data["last_donation"] = null;
            }

            $data["password"] = password_hash($password, PASSWORD_DEFAULT);
            $data["role"] = $role;
            $data["status"] = ($role == "Admin" && $mydb->countRole("Admin") > 0) ? "Pending" : "Approved";

            $mydb->insertUser($data);
            header("Location: ../view/login.php?registered=1");
            exit();
        }
    }

    $error = implode("<br>", $errors);
}
?>
