<header>
    <h1>Blood Donation</h1>
    <nav>
        <?php $page = basename($_SERVER["PHP_SELF"]);
        $links = ["home.php" => "Home"];
        if (isset($me)) {
            $links[strtolower($me["role"]) . "_dashboard.php"] = "Dashboard";
            $links["profile.php"] = "Edit Profile";
            $links["../control/logout_control.php"] = "Logout";
        } else {
            $links["login.php"] = "Login";
        }
        foreach ($links as $url => $text) {
            $class = $page == $url ? "active" : "";
            echo "<a class='$class' href='$url'>$text</a>";
        } ?>
    </nav>
</header>
