<?php
// Start the session
session_start();
?>

<!DOCTYPE html>
<html>
<body>

    <?php
        // Set session variables
        $_SESSION["favcolor"] = "blue";
        $_SESSION["favanimal"] = "otter";
        echo "Session variables are set.";
        echo "<br>";
    ?>

    <?php
        // Output session variables that were set on previous page
        if(isset($_SESSION["favcolor"])) {
        echo "Favorite color is " . $_SESSION["favcolor"] . ".<br>";
        echo "Favorite animal is " . $_SESSION["favanimal"] . ".";
        } else {
        echo "No session data found.";
        }
    ?>

    <?php
        print_r($_SESSION);
    ?>

</body>
</html>