<?php include "../control/admin_control.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title><link rel="stylesheet" href="../css/admin_dashboard.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
    <img class="photo" src="../images/<?php echo h($me["photo"] ?: "logo.svg"); ?>" alt="Profile picture">
    <a class="button" href="profile.php">Edit Profile</a>
    <h2>Welcome, <?php echo h($me["name"]); ?></h2>
    <p>Donors: <?php echo $mydb->countRole("Donor"); ?> | Seekers: <?php echo $mydb->countRole("Seeker"); ?></p>

    <h3>Search users</h3>
    <input type="text" id="key" placeholder="Type a name">
    <div class="table-box"><table id="result"></table></div>

    <h3>All users</h3>
    <div class="table-box"><table>
    <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($users as $u) { ?>
        <tr><td><?php echo h($u["name"]); ?></td><td><?php echo h($u["email"]); ?></td><td><?php echo $u["role"]; ?></td><td><?php echo $u["status"]; ?></td>
        <td><form method="post"><input type="hidden" name="id" value="<?php echo $u["id"]; ?>">
            <?php if ($u["status"] == "Pending") echo "<button name='approve'>Approve</button>"; ?>
            <?php if ($u["id"] != $me["id"]) echo "<button name='delete'>Delete</button>"; ?>
        </form></td></tr>
    <?php } ?>
    </table></div>

    <h3>Blood requests</h3>
    <div class="table-box"><table>
    <tr><th>Seeker</th><th>Donor</th><th>Date</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($requests as $r) { ?>
        <tr><td><?php echo h($r["seeker"]); ?></td><td><?php echo h($r["donor"]); ?></td><td><?php echo $r["need_date"]; ?></td><td><?php echo $r["status"]; ?></td>
        <td><form method="post"><input type="hidden" name="id" value="<?php echo $r["id"]; ?>">
            <?php if ($r["status"] == "Accepted") echo "<button name='complete'>Complete</button>"; ?>
            <button name="remove">Delete</button></form></td></tr>
    <?php } ?>
    </table></div>
</main>
<script src="../js/search.js"></script>
</body>
</html>
