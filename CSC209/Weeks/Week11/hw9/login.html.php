<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="./style/styles.css">
</head>
<body>
    <div class="form-container">
        <form action="./register.php" method="post" id="form">
            <h1>Register</h1>
            <p class="hint">Create a username and password.</p>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <!-- MIN LENGTH FOR PASSWORD -->
            <input type="password" id="password" name="password" minlength="10" required>

            <button type="submit">Register</button>
        </form>
    </div>

    <script>
        const form = document.getElementById("form");
        const password = document.getElementById("password");

        form.addEventListener("submit", (event) => {
            const plength = password.value.length;

            if (plength < 10) {
                alert("Password must be at least 10 characters.");
                event.preventDefault();
            }
        });
    </script>
</body>
</html>