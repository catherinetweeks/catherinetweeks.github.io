<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Start the session
    session_start();
    ?>

    <?php
    // Set session variables
    $_SESSION["favcolor"] = "green";
    $_SESSION["favanimal"] = "cat";
    echo "Session variables are set.";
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
    // Unset all session variables
    session_unset();

    // Destroy the session
    session_destroy();

    echo "You have been logged out."
    ?>
</body>
</html>