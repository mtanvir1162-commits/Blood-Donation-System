<?php
$need = "Admin";
include "auth_control.php";

if (isset($_POST["id"])) {
    $id = (int)$_POST["id"];
    if (isset($_POST["approve"])) $mydb->approveAdmin($id);
    if (isset($_POST["delete"]) && $id != $me["id"]) $mydb->deleteUser($id);
    if (isset($_POST["complete"])) $mydb->completeRequest($id);
    if (isset($_POST["remove"])) $mydb->removeRequest($id);
    header("Location: admin_dashboard.php");
    exit();
}
$users = $mydb->searchUsers("");
$requests = $mydb->getRequests();
