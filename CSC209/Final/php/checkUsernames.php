<?php
    // returns true if username is unique, false if taken
    function checkUsernames($users, $username) {
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                // error_log("NAME IS NOT UNIQUE");
                return false;
            }
        }
        // error_log("NAME IS UNIQUE");
        return true;
    }
?>