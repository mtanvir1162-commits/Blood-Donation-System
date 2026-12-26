<?php
include "auth_control.php";
header("Content-Type: application/json");

$key = trim($_GET["key"] ?? "");
$rows = [];
if ($me["role"] == "Seeker") $rows = $mydb->searchDonors($key);
if ($me["role"] == "Admin") $rows = $mydb->searchUsers($key);
echo json_encode($rows);
