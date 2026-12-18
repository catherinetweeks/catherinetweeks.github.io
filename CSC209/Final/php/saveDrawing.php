<?php
    session_start();

    // make sure the user is logged in
    if (!isset($_SESSION['username'])) {
        echo "Error: Not logged in.";
        exit;
    }

    // get username and image data to create file path for image
    $username = $_SESSION['username'];
    $imageData = $_POST['image'];

    // make sure only actual image is being saved
    $imageData = str_replace('data:image/png;base64,', '', $imageData);

    // decode the image data so PHP can save it as a real image file
    $imageData = base64_decode($imageData);
    // get the correct directory
    $userFolder = "../users/" . $username;

    // give the drawing a unique filename based on unix time being saved
    $fileName = $userFolder . "/drawing_" . time() . ".png";

    // save the image inside the user's folder
    file_put_contents($fileName, $imageData);

    // return the user to the gallery
    header("Location: ../main.html.php");
    exit;

?>