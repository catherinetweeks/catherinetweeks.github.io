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
        session_start();
        $_SESSION = [];
        session_destroy();
        exit;
    ?>
</body>
<script>
    // Source for session end/logout code: https://codefinity.com/courses/v2/b3dbefba-cce2-49f0-b83c-457d299b2ab0/2c0ba2ff-7c20-4d93-9299-cad34ffee153/bb31e2b8-8861-4000-8ce6-571454cba6af
</script>
</html>
