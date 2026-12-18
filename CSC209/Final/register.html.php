<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="main-container">
        <div class="login-form">

            <h1>Register</h1>

            <!-- check if user is being redirected because username already chosen -->
            <?php if (isset($_GET['error'])): ?>
                <p style="color: red;">Username already chosen. Please try again.</p>
            <?php endif; ?>
            
            <!-- register form -->
            <form action="./php/createUser.php" method="post">
                <label for="username">Username:</label>
                <input type="text" name="username" required><br><br>
                <label for="password">Password:</label>
                <input type="password" name="password" required><br><br>
                <input type="submit" value="Register" class="login-btn">
            </form>
        </div>
        
            <p>Already have an account? <a href="./login.html.php">Log in here.</a></p>
            <a href="./entry.html">Back to main page</a>
    </div>
</body>
</html>