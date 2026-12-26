<?php
include "auth_control.php";

$message = "";
if (isset($_POST["update"])) {
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    if (empty($name) || empty($address) || !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $message = "Enter name, address and a valid phone.";
    } else {
        $mydb->updateUser($me["id"], $name, $phone, $address);
        $me = $mydb->getUser($me["id"]);
        $message = "Profile updated.";
    }
}
if (isset($_POST["upload"]) && $me["role"] != "Seeker") {
    $file = $_FILES["photo"];
    $types = ["image/jpeg" => "jpg", "image/png" => "png"];
    $type = $file["error"] == 0 ? mime_content_type($file["tmp_name"]) : "";

    if (!isset($types[$type]) || $file["size"] > 2000000) {
        $message = "Choose a JPG or PNG image under 2 MB.";
    } else {
        $photo = "user_" . $me["id"] . "_" . time() . "." . $types[$type];
        if (move_uploaded_file($file["tmp_name"], "../images/" . $photo)) {
            $mydb->updatePhoto($me["id"], $photo);
            $me = $mydb->getUser($me["id"]);
            $message = "Photo updated.";
        } else {
            $message = "Upload failed.";
        }
    }
}
if (isset($_POST["change"])) {
    if (!password_verify($_POST["old"], $me["password"]) || strlen($_POST["new"]) < 6) {
        $message = "Wrong current password or new password is too short.";
    } else {
        $mydb->updatePassword($me["id"], password_hash($_POST["new"], PASSWORD_DEFAULT));
        $message = "Password changed.";
    }
}
if (isset($_POST["remove"]) && $me["role"] != "Admin") {
    $mydb->deleteUser($me["id"]);
    header("Location: ../control/logout_control.php");
    exit();
}
