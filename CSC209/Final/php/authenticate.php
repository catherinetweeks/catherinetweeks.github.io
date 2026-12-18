<?php
    // this file takes in a username and a password and checks it against the usernames and passwords in the users.json file.
    include "./functions/validateUser.php";

    // get username and password
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    // get the contents of the users.json file
    $users = json_decode(file_get_contents('../users/users.json'), true);

    // check username and password against json contents
    validateUser($users, $username, $password);

    // if user CANNOT be validated, return to the login page with an error
    header('Location: ../login.html.php?error=loginError');
    exit;

?>