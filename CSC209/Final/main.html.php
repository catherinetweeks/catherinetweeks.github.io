<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drawing Library</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <?php
        session_start();
        // add logic that if there's no session username it redirects to login
        echo "<h1>Hello, " . ucfirst($_SESSION["username"]) . " </h1>";
    ?> 

    <a href="./logout.html.php">Logout</a>
    
</body>
</html>