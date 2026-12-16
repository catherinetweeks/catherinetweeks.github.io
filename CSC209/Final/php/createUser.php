<?php
    include "checkUsernames.php";
    session_start();

    // get username and password
    $username = $_POST['username'];
    $password = $_POST['password'];

    // get users list json
    $filePath = '../users/users.json';
    $users = json_decode(file_get_contents($filePath), true);

    // check if username is unique
    if (checkUsernames($users, $username) == true) {
        // add new user to json
        $users[] = [
            "username" => $username,
            "password" => $password
        ];
        file_put_contents($filePath, json_encode($users, JSON_PRETTY_PRINT));

        // create the user's personal folder inside users
        $userFolder = "../users/" . $username;
        if (!is_dir($userFolder)) {
            mkdir($userFolder);
        }
        
        // log the user in immediately and redirect
        $_SESSION["username"] = $username;
        header('Location: ../main.html.php?success=loginSuccess');
    } else {
        // if username already exists redirect with error
        header('Location: ../register.html.php?error=loginError');
    exit;
    }
?>