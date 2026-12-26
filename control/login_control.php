<?php
include "../model/db.php";
session_start();

$error = "";
$email = $_COOKIE["email"] ?? "";

if (isset($_POST["submit"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if (empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must contain at least 6 characters.";
    } elseif (!in_array($role, ["Admin", "Donor", "Seeker"])) {
        $error = "Select a valid user category.";
    } else {
        $mydb = new mydb();
        $user = $mydb->getUserByEmail($email);

        if (!$user || $user["role"] != $role || !password_verify($password, $user["password"])) {
            $error = "Invalid login information.";
        } elseif ($user["status"] != "Approved") {
            $error = "Your account is not approved yet.";
        } else {
            session_regenerate_id(true);
            $_SESSION["id"] = $user["id"];
            setcookie("email", isset($_POST["remember"]) ? $email : "", time() + (isset($_POST["remember"]) ? 604800 : -3600), "/");
            header("Location: ../view/" . strtolower($role) . "_dashboard.php");
            exit();
        }
    }
}
