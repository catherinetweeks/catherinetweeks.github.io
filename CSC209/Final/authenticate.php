<?php
    session_start();

    // if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //     $username = $_POST['username'];
    //     $password = $_POST['password'];
    // }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $users = json_decode(file_get_contents('../users/users.json'), true);
    
?>