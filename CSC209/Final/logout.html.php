<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <h1>You have been logged out.</h1>
    <a href="./login.html.php">Log in again</a>
    <?php
        // delete all session variables when user logs out
        session_start();
        $_SESSION = [];
        session_destroy();
        exit;
    ?>
</body>
</html>
