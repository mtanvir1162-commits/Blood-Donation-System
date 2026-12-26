<?php include "../control/seeker_control.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Seeker Dashboard</title><link rel="stylesheet" href="../css/seeker_dashboard.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
    <h2>Welcome, <?php echo h($me["name"]); ?></h2>
    <p class="error"><?php echo $error; ?></p>
    <h3>Find donors</h3>
    <select id="key"><option value="">Blood group</option>
        <?php foreach (["A+","A-","B+","B-","AB+","AB-","O+","O-"] as $g) echo "<option>$g</option>"; ?>
    </select>
    <div class="table-box"><table id="result"></table></div>

    <form method="post">
        <h3>Send request</h3>
        <p id="selected">Search and select a donor first.</p>
        <input type="hidden" name="donor_id" id="donor_id">
        <label>Bags</label><input type="number" name="bags">
        <label>Needed date</label><input type="date" name="need_date">
        <label>Note</label><input type="text" name="note">
        <button name="send">Send</button>
    </form>

    <h3>My requests</h3>
    <div class="table-box"><table>
    <tr><th>Donor</th><th>Bags / Date</th><th>Status</th></tr>
    <?php foreach ($requests as $r) { ?>
        <tr><td><?php echo h($r["donor"]); if ($r["status"] == "Accepted") echo " - " . h($r["donor_phone"]); ?></td>
        <td><?php if ($r["status"] == "Pending") { ?>
            <form method="post"><input type="hidden" name="id" value="<?php echo $r["id"]; ?>">
            <input type="number" name="bags" value="<?php echo $r["bags"]; ?>"><input type="date" name="need_date" value="<?php echo $r["need_date"]; ?>">
            <button name="edit">Update</button><button name="cancel">Cancel</button></form>
        <?php } else echo $r["bags"] . " / " . $r["need_date"]; ?></td>
        <td><?php echo $r["status"]; ?></td></tr>
    <?php } ?>
    </table></div>
</main>
<script src="../js/search.js"></script>
</body>
</html>
