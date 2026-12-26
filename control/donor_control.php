<?php
$need = "Donor";
include "auth_control.php";

if (isset($_POST["save"])) {
    $available = $_POST["available"] == "Yes" ? "Yes" : "No";
    $mydb->setAvailability($me["id"], $available, $_POST["last_donation"] ?: null);
    header("Location: donor_dashboard.php");
    exit();
}
if (isset($_POST["answer"]) && in_array($_POST["answer"], ["Accepted", "Rejected"])) {
    $mydb->answerRequest((int)$_POST["id"], $me["id"], $_POST["answer"]);
    header("Location: donor_dashboard.php");
    exit();
}
$requests = $mydb->getRequests("donor_id", $me["id"]);
