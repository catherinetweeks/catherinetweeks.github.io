<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save users</title>
</head>
<body>
    <?php
        $user = htmlspecialchars($_GET["name"] ?? '');
        $pass  = htmlspecialchars($_GET["pass"] ?? '');

        echo "<p> Username: " . $user . "</p><br>";
        echo "<p> Password: ". $pass . "</p>";


        if (file_exists("./output/users.txt")) {

        } else {
            
        }
    ?>
</body>
</html>