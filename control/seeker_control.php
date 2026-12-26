<?php
$need = "Seeker";
include "auth_control.php";

$error = "";
if (isset($_POST["send"]) || isset($_POST["edit"])) {
    $bags = (int)($_POST["bags"] ?? 0);
    $date = $_POST["need_date"] ?? "";

    if ($bags < 1 || $bags > 5 || empty($date) || $date < date("Y-m-d")) {
        $error = "Enter 1 to 5 bags and a valid future date.";
    } elseif (isset($_POST["edit"])) {
        $mydb->updateRequest((int)$_POST["id"], $me["id"], $bags, $date);
    } else {
        $donor = $mydb->getUser((int)$_POST["donor_id"]);
        if ($donor && $donor["role"] == "Donor") {
            $mydb->addRequest($me["id"], $donor["id"], $bags, $date, trim($_POST["note"] ?? ""));
        } else {
            $error = "Select a donor first.";
        }
    }
}
if (isset($_POST["cancel"])) $mydb->deleteRequest((int)$_POST["id"], $me["id"]);
$requests = $mydb->getRequests("seeker_id", $me["id"]);
