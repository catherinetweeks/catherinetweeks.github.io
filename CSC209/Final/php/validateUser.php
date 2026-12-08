<?php
    // This functions intakes a JSON of username and password information and checks a given username and password against previous data.
    function validateUser($users, $username, $password) {
        session_start();


        foreach ($users as $i => $user) {
            if ($user['username'] === $username && $user['password'] === $password) {

                $_SESSION["username"] = $username;

                if ($user['username'] === 'admin') {
                    header('Location: ../admin/admin.html.php'); // send admin to the admin page
                } else {
                    header('Location: ../main.html.php');
                }
                exit;
            }
        }
    }
?>