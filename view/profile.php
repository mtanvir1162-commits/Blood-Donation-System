<?php include "../control/profile_control.php"; ?>
<!DOCTYPE html>
<html>
<head><title>My Profile</title><link rel="stylesheet" href="../css/profile.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
    <p class="success"><?php echo $message; ?></p>
    <?php if ($me["role"] != "Seeker") { ?>
    <form method="post" enctype="multipart/form-data">
        <h3>Profile picture</h3>
        <img class="photo" src="../images/<?php echo h($me["photo"] ?: "logo.svg"); ?>" alt="Profile picture">
        <input type="file" name="photo" accept="image/jpeg,image/png">
        <button name="upload">Upload</button>
    </form>
    <?php } ?>
    <form method="post">
        <h2>Edit Profile</h2>
        <label>Name</label><input type="text" name="name" value="<?php echo h($me["name"]); ?>">
        <label>Phone</label><input type="text" name="phone" value="<?php echo h($me["phone"]); ?>">
        <label>Address</label><input type="text" name="address" value="<?php echo h($me["address"]); ?>">
        <button name="update">Update</button>
    </form>
    <form method="post">
        <h3>Change password</h3>
        <label>Current</label><input type="password" name="old">
        <label>New</label><input type="password" name="new">
        <button name="change">Change</button>
        <?php if ($me["role"] != "Admin") { ?>
            <button name="remove" onclick="return confirm('Delete your account?')">Delete my account</button>
        <?php } ?>
    </form>
</main>
</body>
</html>
