<?php
    session_start();

    if (!isset($_SESSION['username'])) {
        echo "Error: Not logged in.";
        exit;
    }

    $username = $_SESSION['username'];
    $data = json_decode(file_get_contents('php://input'), true);
    $imageData = $data['image'] ?? '';

    if ($imageData) {
        $imageData = str_replace('data:image/png;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $decodedImage = base64_decode($imageData);

        $userFolder = "../users/" . $username;
        if (!is_dir($userFolder)) {
            mkdir($userFolder, 0777, true);
        }
        // give a unique name to the file using current time 
        $fileName = $userFolder . "/drawing_" . time() . ".png";
        file_put_contents($fileName, $decodedImage);

        echo "Drawing saved!";
    } else {
        echo "Error: No image data received.";
    }
?>