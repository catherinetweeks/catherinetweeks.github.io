<?php
    include "validateUser.php";

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $users = json_decode(file_get_contents('../users/users.json'), true);

    validateUser($users, $username, $password);

    header('Location: ../login.html.php?error=loginError');
    exit;

?>