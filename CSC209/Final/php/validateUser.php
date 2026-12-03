<?php
    function validateUser($users, $username, $password) {
        foreach ($users as $i => $user) {
            if ($user['username'] === $username && $user['password'] === $password) {

                if ($user['username'] === 'admin') {
                    header('Location: ./Admin/admin.html.php'); // send admin to the admin page
                } else {
                    header('Location: ./User/' . $username . '/user.html.php');
                }
                exit;
            }
        }
    }
?>