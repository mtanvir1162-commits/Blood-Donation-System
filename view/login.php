<?php include "../control/login_control.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="../css/login.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
<form method="post" id="loginForm" novalidate>
    <h2>Login</h2>
    <p class="success"><?php if (isset($_GET["registered"])) echo "Registration successful. Please login."; ?></p>
    <label>Email</label><input type="text" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>">
    <label>Password</label><input type="password" name="password" id="password">
    <label>User type</label>
    <select name="role" id="role"><option value="">Select</option><option>Admin</option><option>Donor</option><option>Seeker</option></select>
    <label><input type="checkbox" name="remember"> Remember me</label>
    <p class="error" id="error"><?php echo htmlspecialchars($error); ?></p>
    <button name="submit">Login</button>
</form>
</main>
<script src="../js/login.js"></script>
</body>
</html>
