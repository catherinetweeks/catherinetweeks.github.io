<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Draw online!</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <?php
        session_start();
        if (!isset($_SESSION['username'])) {
            header('Location: ./login.html.php');
            exit;
        }
    ?>
    <h3>New Drawing</h3>

    <canvas id="drawingCanvas" width="800" height="600" style="cursor: crosshair;"></canvas>
    <br><br>

    <button id="clearBtn">Clear</button>
    <button id="saveBtn">Save Drawing</button>
    <a href="./main.html.php">Back to Gallery</a>

    <script src="./js/draw.js"></script>
    
</body>
</html>