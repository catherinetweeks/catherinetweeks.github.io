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

    <?php if (isset($_GET['success'])): ?>
        <p>You've successfully been registered!</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p>Drawing deleted.</p>
    <?php endif; ?>

    <h1>Hello, <?php echo htmlspecialchars(ucfirst($username)); ?></h1>
    <a href="./logout.html.php">Logout</a>

    <div class="gallery-grid">
        <!-- First item: Plus sign button to start a new drawing -->
        <a href="./draw.html.php" class="grid-item new-drawing-btn" title="New Drawing">+</a>

        <!-- Loop through user's saved PNGs -->
        <?php
            $files = array_reverse(glob("./users/$username/*.png"));

            foreach ($files as $file):
                // Get just the file name (e.g., "drawing1.png")
                $filename = basename($file);
        ?>
            <div class="grid-item" onclick="openModal('<?= $file ?>', '<?= $filename ?>')">
                <img src="<?= $file ?>" alt="Saved drawing">
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Modal Window -->
    <dialog id="drawingModal">
        <div class="modal-content">
            <img id="modalImage" src="" alt="Full size drawing">
            
            <div class="modal-actions">
                <!-- Close Button -->
                <button type="button" onclick="closeModal()">Close</button>

                <!-- Delete Form -->
                <form action="./php/delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this drawing?');">
                    <input type="hidden" name="filename" id="deleteFilename" value="">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </div>
        </div>
    </dialog>

    <script>
        const modal = document.getElementById('drawingModal');
        const modalImg = document.getElementById('modalImage');
        const deleteInput = document.getElementById('deleteFilename');

        function openModal(filePath, fileName) {
            modalImg.src = filePath;       // Set the image preview
            deleteInput.value = fileName;  // Put the filename into the hidden form input
            modal.showModal();             // Built-in browser function to open <dialog>
        }

        function closeModal() {
            modal.close();                 // Built-in browser function to close <dialog>
        }

        // Optional: Close modal if user clicks the dark backdrop outside the box
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>

</body>
</html>