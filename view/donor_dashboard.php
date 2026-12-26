<?php include "../control/donor_control.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Donor Dashboard</title><link rel="stylesheet" href="../css/donor_dashboard.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
    <img class="photo" src="../images/<?php echo h($me["photo"] ?: "logo.svg"); ?>" alt="Profile picture">
    <a class="button" href="profile.php">Edit Profile</a>
    <h2>Welcome, <?php echo h($me["name"]); ?> (<?php echo h($me["blood_group"]); ?>)</h2>
    <form method="post">
        <label>Available to donate?</label>
        <select name="available"><option>Yes</option><option <?php if ($me["available"] == "No") echo "selected"; ?>>No</option></select>
        <label>Last donation</label><input type="date" name="last_donation" value="<?php echo $me["last_donation"]; ?>">
        <button name="save">Save</button>
    </form>
    <h3>Requests for you</h3>
    <div class="table-box"><table>
    <tr><th>Seeker</th><th>Bags</th><th>Date</th><th>Note</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($requests as $r) { ?>
        <tr><td><?php echo h($r["seeker"]); if ($r["status"] == "Accepted") echo " - " . h($r["seeker_phone"]); ?></td>
        <td><?php echo $r["bags"]; ?></td><td><?php echo $r["need_date"]; ?></td><td><?php echo h($r["note"]); ?></td><td><?php echo $r["status"]; ?></td>
        <td><?php if ($r["status"] == "Pending") { ?>
            <form method="post"><input type="hidden" name="id" value="<?php echo $r["id"]; ?>">
            <button name="answer" value="Accepted">Accept</button><button name="answer" value="Rejected">Reject</button></form>
        <?php } ?></td></tr>
    <?php } ?>
    </table></div>
</main>
</body>
</html>
