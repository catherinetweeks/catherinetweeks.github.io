<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <h1>Login</h1>
    <form action="authenticate.php" method="post">
        <label for="username">Username:</label>
        <input type="text" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>

    <a href="./register.html.php">No account? Register here.</a>
    
</body>
<script>
    // sources: 
    // PHP login form: https://www.w3schools.com/howto/howto_css_login_form.asp, https://codefinity.com/courses/v2/b3dbefba-cce2-49f0-b83c-457d299b2ab0/2c0ba2ff-7c20-4d93-9299-cad34ffee153/bb31e2b8-8861-4000-8ce6-571454cba6af, https://towardsdev.com/creating-a-php-mysql-login-page-ca8b157dc768
    // 
</script>
</html>