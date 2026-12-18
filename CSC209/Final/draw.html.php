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
        // start php session and make sure username is set. if username is not set (user is not logged in), redirect to login page
        session_start();
        if (!isset($_SESSION['username'])) {
            header('Location: ./login.html.php');
            exit;
        }
    ?>

    <div class="main-container">

        <h1>New Drawing</h1>

        <!-- drawing canvas -->
        <canvas id="drawingCanvas" width="800" height="500" style="cursor: crosshair;"></canvas>

        <!-- buttons beneath canvas -->
        <div class="canvas-button-container">
            <button id="clearBtn" class="canvas-btn">Clear</button>
            <button id="saveBtn" class="canvas-btn">Save Drawing</button>
        </div>

        <!-- form that sends the drawing to PHP (hidden) -->
        <form id="saveForm" action="./php/saveDrawing.php" method="POST">
            <input type="hidden" name="image" id="imageInput">
        </form>

        <script src="./js/draw.js"></script>
        
        <a href="./main.html.php">Back to Gallery</a>
    </div>
    
</body>
</html>