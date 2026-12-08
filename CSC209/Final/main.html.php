<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drawing Library</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <?php
        session_start();
    ?>

    <?php if (isset($_GET['success'])): ?>
        <p>You've successfully been registered!</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['username'])): ?>
        <h1>Hello, <?php echo ucfirst($_SESSION["username"]); ?></h1>
        <a href="./logout.html.php">Logout</a>

        <div class="gallery-grid">
            <!-- First item: Plus sign button to start a new drawing -->
            <a href="./draw.html.php" class="grid-item new-drawing-btn" title="New Drawing">+</a>

            <!-- Loop through user's saved PNGs -->
            <?php
                $username = $_SESSION["username"];
                $files = array_reverse(glob("./users/$username/*"));

                foreach ($files as $file):
            ?>
                <div class="grid-item">
                    <img src="<?= $file ?>" alt="Saved drawing">
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- if there is no username then direct back to login -->
    <?php if (!isset($_SESSION['username'])): ?>
        <?php header('Location: login.html.php'); ?>
    <?php endif; ?>
</body>
</html>