<?php
    session_start();
    // Redirect immediately before outputting any HTML
    if (!isset($_SESSION['username'])) {
        header('Location: login.html.php');
        exit();
    }
    $username = $_SESSION["username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drawing Library</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <!-- if user just logged in for the first time after registering, how confirmation message-->
    <?php if (isset($_GET['success'])): ?>
        <p>You've successfully been registered!</p>
    <?php endif; ?>

    <!-- welcome message and logout button -->
    <h1>Hello, <?php echo htmlspecialchars(ucfirst($username)); ?></h1>
    <a href="./logout.html.php">Logout</a>

    <!-- user's gallery -->
    <div class="gallery-grid">
        <!-- first item in the grid is a button to make a new drawing -->
        <a href="./draw.html.php" class="grid-item new-drawing-btn" title="New Drawing">+</a>

        <!-- loop through saved drawings and display them -->
        <?php
            $files = array_reverse(glob("./users/$username/*.png"));

            foreach ($files as $file):
                // get just filename
                $filename = basename($file);
        ?>
            <div class="grid-item" onclick="openModal('<?= $file ?>', '<?= $filename ?>')">
                <img src="<?= $file ?>" alt="Drawing">
            </div>
        <?php endforeach; ?>
    </div>

    <!-- modal window -->
    <dialog id="drawingModal">
        <div class="modal-content">

            <!-- close button -->
            <button type="button" class="close-btn" onclick="closeModal()">
                &times;
            </button>

            <!-- drawing (src is set to the filepath when javascript is called) -->
            <img id="modalImage" src="" alt="Full size drawing">

            <!-- delete -->
            <form action="./php/delete.php" method="POST">

                <input type="hidden" name="filename" id="deleteFilename" value="">

                <button type="submit" class="delete-btn">Delete</button>
            </form>

        </div>
    </dialog>

    <script>
        const modal = document.getElementById('drawingModal');
        const modalImg = document.getElementById('modalImage');
        const deleteInput = document.getElementById('deleteFilename');

        // function to open modal
        function openModal(filePath, fileName) {
            modalImg.src = filePath;
            deleteInput.value = fileName;
            modal.showModal();
        }

        function closeModal() {
            modal.close(); 
        }

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>

</body>
</html>