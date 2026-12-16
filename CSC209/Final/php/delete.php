<?php
session_start();

// make sure user is logged in and submitted the form
if (isset($_SESSION['username']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filename'])) {
    
    $username = $_SESSION['username'];
    $filename = basename($_POST['filename']); 
    $filepath = "../users/$username/$filename";

    // check if the file exists before deleting it with unlink()
    if (file_exists($filepath)) {
        unlink($filepath);
    }
// }

// send the user back to the gallery
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();
?>