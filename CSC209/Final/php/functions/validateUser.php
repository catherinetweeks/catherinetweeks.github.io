<?php
    // this function takes in an array of all users, a username, and a password and checks that the user exists and the username and password match.
    function validateUser($users, $username, $password) {
        session_start();

        // loop through every user and check username and password
        foreach ($users as $i => $user) {
            if ($user['username'] === $username && $user['password'] === $password) {

                $_SESSION["username"] = $username;

                if ($user['username'] === 'admin') {
                    header('Location: ../admin/admin.html.php'); // send admin to the admin page if admin logs in
                } else {
                    header('Location: ../main.html.php'); // send successful login to the main gallery page
                }
                exit;
            }
        }
    }
?>