<?php
    session_start();

    if ($SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
    }
    // logic to create new user file and add user data to json 
    
?>