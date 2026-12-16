<?php
    session_start();

    // make sure the user is logged in
    if (!isset($_SESSION['username'])) {
        echo "Error: Not logged in.";
        exit;
    }

    $username = $_SESSION['username'];
    $imageData = $_POST['image'];

    // get only actual image, no extra data
    $imageData = str_replace('data:image/png;base64,', '', $imageData);

    // decode the image data so PHP can save it as a real image file
    $imageData = base64_decode($imageData);
    $userFolder = "../users/" . $username;

    // give the drawing a unique filename based on time being saved
    $fileName = $userFolder . "/drawing_" . time() . ".png";

    // save the image inside the user's folder
    file_put_contents($fileName, $imageData);

    // return the user to the gallery
    header("Location: ../main.html.php");
    exit;

?>