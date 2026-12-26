<!DOCTYPE html>
<html>
<head><title>Home | Blood Donation</title><link rel="stylesheet" href="../css/home.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
    <div class="banner">
        <img src="../images/logo.svg" width="70" alt="Blood drop">
        <h2>Donate blood, save a life</h2>
        <p>Find a donor by blood group, or register to help someone.</p>
        <a class="button" href="login.php">Login</a>
    </div>
    <div class="cards">
        <div class="card">
            <h3>Donor</h3>
            <p>Share your blood group and accept requests.</p>
            <a class="button" href="register.php?role=Donor">Register</a>
        </div>
        <div class="card">
            <h3>Seeker</h3>
            <p>Search donors and send a blood request.</p>
            <a class="button" href="register.php?role=Seeker">Register</a>
        </div>
        <div class="card">
            <h3>Admin</h3>
            <p>Manage users and blood requests.</p>
            <a class="button" href="register.php?role=Admin">Register</a>
        </div>
    </div>
    <h3>How it works</h3>
    <p>Register, search a donor, send a request, and get the phone number after the donor accepts.</p>
</main>
</body>
</html>
