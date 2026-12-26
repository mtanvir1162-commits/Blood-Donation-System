<?php include "../control/register_control.php";
function field($label, $name, $type = "text") {
    $value = htmlspecialchars($_POST[$name] ?? "");
    echo "<label>$label</label><input type='$type' name='$name' id='$name' value='$value'>";
}
function choice($label, $name, $options) {
    echo "<label>$label</label><select name='$name' id='$name'><option value=''>Select</option>";
    foreach ($options as $o) {
        $selected = ($_POST[$name] ?? "") == $o ? "selected" : "";
        echo "<option $selected>$o</option>";
    }
    echo "</select>";
}
$groups = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
?>
<!DOCTYPE html>
<html>
<head><title><?php echo $role; ?> Registration</title><link rel="stylesheet" href="../css/register.css"></head>
<body>
<?php include "menu.php"; ?>
<main>
<form method="post" id="regForm" novalidate>
    <h2><?php echo $role; ?> Registration</h2>
    <?php
    field("Name", "name");
    field("Email", "email");
    field("Phone", "phone");
    field("Address / Area", "address");
    if ($role == "Donor") {
        choice("Blood group", "blood_group", $groups);
        choice("Gender", "gender", ["Male", "Female"]);
        field("Age", "age", "number");
        field("Weight (kg)", "weight", "number");
        field("Last donation (optional)", "last_donation", "date");
    } elseif ($role == "Seeker") {
        choice("Blood group needed", "blood_group", $groups);
    } else {
        field("Employee ID (4 digits)", "employee_id");
        field("Designation", "designation");
        field("Office", "office");
        choice("Shift", "shift", ["Day", "Night"]);
        field("Joining date", "join_date", "date");
    }
    field("Password", "password", "password");
    field("Confirm password", "confirm", "password");
    ?>
    <div class="error" id="error" style="color:red; margin:10px 0;"><?php echo $error; ?></div>
    <button name="submit">Register</button>
</form>
</main>
<script src="../js/register.js?v=2"></script>
</body>
</html>
