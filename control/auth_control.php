<?php
include "../model/db.php";
session_start();

$mydb = new mydb();
$me = isset($_SESSION["id"]) ? $mydb->getUser($_SESSION["id"]) : null;

// $need is set by the page: "Admin", "Donor" or "Seeker"
if (!$me || (isset($need) && $me["role"] != $need)) {
    header("Location: ../view/login.php");
    exit();
}

function h($text) { return htmlspecialchars($text ?? ""); }
