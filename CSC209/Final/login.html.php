<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="main-container">
        <div class="login-form">

            <h1>Login</h1>

            <!-- if previous bad login attempt detected show error message -->
            <?php if (isset($_GET['error'])): ?>
                <p style="color: red;">Invalid username or password. Please try again.</p>
            <?php endif; ?>

            <!-- login form -->
            <form action="./php/authenticate.php" method="post">
                <label for="username">Username:</label>
                <input type="text" name="username" required><br><br>
                <label for="password">Password:</label>
                <input type="password" name="password" required><br><br>
                <input type="submit" value="Login" class="login-btn">
            </form>
        </div>
        
            <p>No account? <a href="./register.html.php">Register here.</a></p>
            <a href="./entry.html">Back to main page</a>
    </div>
</body>
</html>