<?php
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="./style/styles.css">
</head>
<body>
    <h1>Registration Successful!</h1>

    <p>Username: <?= htmlspecialchars($username) ?></p>
    <p>Password: <?= htmlspecialchars($password) ?></p>
</body>
</html>