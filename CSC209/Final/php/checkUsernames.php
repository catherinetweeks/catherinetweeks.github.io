<?php
    // returns true if username is unique, false if taken
    function checkUsernames($users, $username) {
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                // name is not unique: return false
                return false;
            }
        }
        // name is unique: return true
        return true;
    }
?>